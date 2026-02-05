<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaldoTest extends TestCase
{
    use RefreshDatabase;
    public function test_sem_moeda(){
        \App\Models\Transacao::create([
            'conta'=>'001',
            'valor'=>100, 
            'moeda'=> 'BRL',
            'tipo'=>'entrada'
        ]);
        $response = $this->getJson('/api/saldo?conta=001');
        $response->assertStatus(200)
            ->assertJson([
                'conta'=>'001',
                'saldos'=>[
                    'BRL'=>100
                ]
            ]);
    }
    public function test_com_moeda(){
        \App\Models\Transacao::create([
            'conta'=>'001',
            'valor'=>100, 
            'moeda'=> 'BRL',
            'tipo'=>'entrada'
        ]);
        \App\Models\Transacao::create([
            'conta'=>'001',
            'valor'=>10, 
            'moeda'=> 'USD',
            'tipo'=>'entrada'
        ]);
        $response = $this->getJson('/api/saldo?conta=001&moeda=BRL');
        $response->assertStatus(200)
            ->assertJson([
                'conta'=> '001',
                'moeda' =>'BRL',
                'saldo'=>150
            ]);
    }
    public function test_Saldo_conta_invalida(){
        $response = $this->getJson('/api/saldo?conta=002&moeda=BRL');
        $response->assertStatus(200)
            ->assertJson([
                'conta'=>'002',
                'saldo'=>0
            ]);
    }
    public function test_Saldo_invalidos(){
        $response = $this->getJson('/api/saldo',[]);
        $response->assertStatus(422);
    }
}
