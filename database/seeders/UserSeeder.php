<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'nom' => 'ABALO',
                'prenom' => 'JEAN',
                'email' => 'abalo.jean@uac.bj',
                'ufr_id' => 3,
                'password' => Hash::make('AJEneam@2024'),
                'role' => 'ROLE_INSCRIPTION',
            ],
            [
                'nom' => 'Deliberation',
                'prenom' => 'Eneam',
                'email' => 'deliberation@eneam.bj',
                'classe_id' => 1,
                'ufr_id' => 1,
                'password' => Hash::make('Deliberation@2025'),
                'role' => 'ROLE_DELIBERATION',
            ],
            // ➜ Ajoute ici tes autres users si tu veux
            // [
            //     'nom' => 'COMLAN',
            //     'prenom' => 'Maurice',
            //     'email' => 'maurice.comlan@uac.bj',
            //     'ufr_id' => 1,
            //     'password' => Hash::make('CMEneam@2024'),
            //     'role' => 'Evaluation',
            // ],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'nom' => $data['nom'],
                    'prenom' => $data['prenom'],
                    'classe_id' => $data['classe_id'] ?? null,
                    'ufr_id' => $data['ufr_id'],
                    'departement_id' => $data['departement_id'] ?? null,
                    'password' => $data['password'],
                    'email_verified_at' => now(),
                    'created_at' => now(),
                ]
            );


            $user->assignRole($data['role']);
        }
    }
}
