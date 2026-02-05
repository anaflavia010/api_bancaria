<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Transacao;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ListaTest extends TestCase
{
    use RefreshDatabase;
    public function test_Lista()
    {
        Transacao::create([
            'conta' => '001',
            'valor' => 100,
            'moeda' => 'BRL',
            'tipo'  => 'entrada',
        ]);
        $response = $this->getJson('/api/transacoes');
        $response->assertStatus(200)
                 ->assertJsonCount(1);
    }
}
