<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RudneiUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Rudnei',
            'email' => 'rudnei@rdrdigital.com.br',
            'cpf' => '020.900.849-01',
            'password' => Hash::make('123456'), // Senha padrão, deve ser alterada no primeiro login
        ]);
    }
}
