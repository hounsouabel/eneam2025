<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'ROLE_ADMINISTRATEUR',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_MANAGER',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_CD',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_DELIBERATION',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_RECLAMATION',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_SECRETAIRE_DES_DEPARTEMENTS',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_EVALUATION',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_PRESENCE',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_PERSONNEL',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_PROGRAMMATION',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_BIBLIOTHECAIRE',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_ASSISTANT_PERSONNEL',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_ASSISTANT_PROGRAMMATION',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_INSCRIPTION',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_RESULTAT',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_ENSEIGNANT',
                'guard_name' => 'web',
            ],
        ];

        $roles = array_unique($roles, SORT_REGULAR);

        foreach ($roles as $role) {
            $existingRole = Role::where('name', $role['name'])
                                 ->where('guard_name', $role['guard_name'])
                                 ->first();

            if (!$existingRole) {
                $currentRole = Role::create([
                    'name' => $role['name'],
                    'guard_name' => $role['guard_name'],
                ]);

                $userData = [
                    'nom' => 'User',
                    'prenom' => $role['name'],
                    'email' => 'user' . strtolower(str_replace(['ROLE_', '_', ' '], '', $role['name'])) . '@uac.bj',
                    'ufr_id' => 1,
                    'password' => Hash::make('Eneam@2025'),
                    'email_verified_at' => now(),
                    'avatar' => '',
                    'created_at' => now(),
                ];

                // Ajouter departement_id uniquement pour ROLE_CD
                if ($role['name'] === 'ROLE_CD') {
                    $userData['departement_id'] = 1;
                }

                $user = User::create($userData);

                $user->assignRole($currentRole->name);
            }
        }
    }
}
