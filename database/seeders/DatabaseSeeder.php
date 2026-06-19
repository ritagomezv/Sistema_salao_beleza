<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
\App\Models\Servico::create(['nome' => 'Corte de Cabelo Feminino', 'descricao' => 'Corte e finalização', 'preco' => 80.00]);
\App\Models\Servico::create(['nome' => 'Manicure e Pedicure', 'descricao' => 'Unhas completas', 'preco' => 50.00]);
\App\Models\Servico::create(['nome' => 'Escova Modeladora', 'descricao' => 'Lavagem e escova', 'preco' => 60.00]);
\App\Models\Servico::create(['nome' => 'Coloração Completa', 'descricao' => 'Aplicação de tinta', 'preco' => 150.00]);
\App\Models\Servico::create(['nome' => 'Hidratação Loreal', 'descricao' => 'Tratamento capilar profundo', 'preco' => 120.00]);


$this->call(ServicoSeeder::class);