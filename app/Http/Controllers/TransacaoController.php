<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transacao;

class TransacaoController extends Controller
{
    private function validarTransacao(Request $request, $comTipo = false){
        $regras =[
            'conta'=>'required|string|min:3', 
            'valor' =>['required','numeric','min:0.01'],
            'moeda'=>['required','string','size:3'],
        ];
        if ($comTipo){
            $regras['tipo']=['required','in:entrada,saida'];}
        $request->validate($regras);
    }
    private function taxaConversao($de,$para){
        $taxas =[
            'BRL' => ['USD' => 0.2, 'EUR' => 0.1],
            'USD' => ['BRL' => 5.0, 'EUR' => 0.9],
            'EUR' => ['BRL' => 5.5, 'USD' => 1.1],
        ];
        if($de==$para){
            return 1;
        }
        if(isset($taxas[$de][$para])){
            return $taxas[$de][$para];
        }else{
            return 0;
        }
    }
    public function index()
    {
        return Transacao::all();
    }
    public function deposito(Request $request)
    {
        $this->validarTransacao($request);
        $transacao = Transacao::create([
            'conta' => $request->conta,
            'valor' => $request -> valor,
            'moeda' => $request ->moeda,
            'tipo' => 'entrada',
        ]);
        return response()->json([
            'mensagem' => 'Depósito realizado com sucesso',
            'dados' => $transacao],201);
    }
    public function saque(Request $request)
    {
        $this->validarTransacao($request);
        $tudo = Transacao::where('conta', $request->conta)->get();
        $saldo = 0;
        foreach($tudo as $t){
            $valor = $t->valor;
            if($t->moeda != $request->moeda){
                $taxa = $this->taxaConversao($t->moeda, $request->moeda);
                $valor *= $taxa;
            }
            if($t->tipo == 'entrada'){
                $saldo += $valor;
            }else{
                $saldo -= $valor;
            }
        }
        if ($saldo < $request->valor){
            return response()->json([
                'mensagem' =>'Saldo insuficiente considerando conversao de moedas'
            ],400);
        }
        $tudo = Transacao::create([
            'conta' => $request -> conta,
            'valor'=> $request->valor,
            'moeda'=>$request->moeda,
            'tipo'=>'saida',
        ]);
        return response()->json([
            'mensagem' =>'Saque realizado com sucesso',
            'dados'=>$tudo
        ],201);
    }
    public function saldo(Request $request){
        $request->validate([
            'conta' =>'required|string|min:3',
            'moeda' => 'sometimes|string|size:3'
        ]);
        $tudo = Transacao::where('conta', $request->conta)->get();
        if(!$request->has('moeda')){
            $saldos=[];
            foreach($tudo as $t){
                if(!isset($saldos[$t->moeda])){
                    $saldos[$t->moeda]=0;
                }
                if ($t->tipo == 'entrada'){
                    $saldos[$t->moeda]+=$t->valor;
                }else{
                    $saldos[$t->moeda]-= $t->valor;
                }
            }
            return response()->json([
                'conta'=>$request->conta,
                'saldos'=> $saldos

            ]);
        }
        $saldo=0;
        foreach($tudo as $t){
            $valor = $t->valor;
            if($t->moeda !== $request->moeda){
                $taxa = $this->taxaConversao($t->moeda, $request->moeda);
                $valor *= $taxa;
            }
            if ($t->tipo == 'entrada'){
                $saldo += $valor;
            }else{
                $saldo -= $valor;
            }
        }
        return response()->json([
            'conta'=>$request->conta,
            'moeda'=>$request->moeda,
            'saldo'=>$saldo
        ]);
    }
}