<?php

namespace Tests\Feature;

use App\Models\Transacao;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaqueTest extends TestCase
{
    use RefreshDatabase;
    public function test_Saque(){
        Transacao::create([
            'conta'=>'001',
            'valor'=>300,
            'moeda'=>'BRL',
            'tipo'=>'entrada'
        ]);
        $response = $this->postJson('/api/saque',[
            'conta'=>'001',
            'valor'=>200,
            'moeda'=>'BRL'
        ]);
        $response->assertStatus(201)
            ->assertJson([
                'mensagem'=>'Saque realizado com sucesso'
        ]);
    }
    public function test_Saque_Convertido(){
        Transacao::create([
            'conta'=>'002',
            'valor'=>100,
            'moeda'=>'BRL',
            'tipo'=>'entrada'
        ]);
        Transacao::create([
            'conta'=>'002',
            'valor'=>50,
            'moeda'=>'USD',
            'tipo'=>'entrada'
        ]);
        $response = $this->postJson('/api/saque',[
            'conta'=>'002',
            'valor'=>150,
            'moeda'=>'BRL'
        ]);
        $response->assertStatus(201)
            ->assertJson([
                'mensagem'=>'Saque realizado com sucesso'
            ]);
    }
    public function test_Saldo_insuficiente(){
        Transacao::create([
            'conta'=>'003',
            'valor'=>50,
            'moeda'=>'BRL',
            'tipo'=>'entrada'
        ]);
        $response =$this->postJson('/api/saque',[
            'conta'=>'003',
            'valor'=>70,
            'moeda'=>'BRL'
        
        ]);
        $response->assertStatus(400)
            ->assertJson([
                'mensagem'=>'Saldo insuficiente considerando conversao de moedas'
            ]);
    }
    public function test_Saque_tudo(){
        Transacao::create([
            'conta'=>'004',
            'valor'=>50,
            'moeda'=>'BRL',
            'tipo'=>'entrada'
        ]);
        $response = $this->postJson('/api/saque',[
            'conta'=>'004',
            'valor'=>50,
            'moeda'=>'BRL'
        ]);
        $response->assertStatus(201)
            ->assertJson([
                'mensagem'=>'Saque realizado com sucesso'
        ]);
    }
    public function test_Saque_zero(){
        Transacao::create([
            'conta'=>'005',
            'valor'=>50,
            'moeda'=>'BRL',
            'tipo'=>'entrada'
        ]);
        $response = $this->postJson('/api/saque',[
            'conta'=>'005',
            'valor'=>0,
            'moeda'=>'BRL'
        ]);
        $response->assertStatus(422)
        ->assertJsonValidationErrors('valor');
    }
    public function test_Saque_moeda_errada(){
        Transacao::create([
            'conta'=>'006',
            'valor'=>50,
            'moeda'=>'BRL',
            'tipo'=>'entrada'
        ]);
        $response = $this->postJson('/api/saque',[
            'conta'=>'006',
            'valor'=>50,
            'moeda'=>'USD'
        ]);
        $response->assertStatus(400)
        ->assertJson([
            'mensagem'=>'Saldo insuficiente considerando conversao de moedas'
        ]);
    }
    public function test_Sawque_invalidos(){
        $response = $this->postJson('/api/saque',[]);
        $response->assertStatus(422);
    }
}
