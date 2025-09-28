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
            'name' => 'Rudnei Moraes',
            'email' => 'rudnei@rdrdigital.com.br',
            'cpf' => '02090084901', // CPF sem formatação para armazenamento
            'password' => Hash::make('Dafe##23121508'), // Nova senha fornecida
        ]);
    }
}
