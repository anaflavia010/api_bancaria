<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepositoTest extends TestCase
{
    use RefreshDatabase;
    public function test_deposito(){
        $response = $this->postJson('/api/deposito',[
            'conta'=>'001',
            'valor' =>200,
            'moeda'=>'BRL'
        ]);
        $response->assertStatus(201)
        ->assertJson([
            'mensagem'=> 'Depósito realizado com sucesso',
            'dados'=>[
                'conta'=>'001',
                'valor'=>200,
                'moeda' =>'BRL',
                'tipo' =>'entrada'
            ]
        ]);
        $this->assertDatabaseHas('transacoes',[
            'conta'=>'001',
            'valor'=>200,
            'moeda'=>'BRL',
            'tipo'=>'entrada'
        ]);
    }
    public function test_Deposito_zero(){
        $response = $this->postJson('/api/deposito',[
            'conta'=>'002',
            'valor'=>0,
            'moeda'=>'BRL',
        ]);
        $response->assertStatus(422)
        ->assertJsonValidationErrors('valor');
    }
    public function test_Deposito_invalidos(){
        $response = $this->postJson('/api/deposito',[]);
        $response->assertStatus(422);
    }
}
