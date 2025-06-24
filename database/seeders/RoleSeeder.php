<?php

namespace Database\Seeders;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            // [
            //     'name' => 'Ufr',
            //     'guard_name' => 'web',
            // ],
            [
                'name' => 'ROLE_ADMINISTRATEUR',
                'display_name' => 'Administrateur',
                'guard_name' => 'web',
            ],

            [
                'name' => 'ROLE_MANAGER',
                'display_name' => 'Manager',
                'guard_name' => 'web',
            ],
            /* [
                'name' => 'ROLE_RESPONSABLE',
                'display_name' => 'Responsable',
                'guard_name' => 'web',
            ], */
            /* [
                'name' => 'ROLE_ETUDIANT',
                'display_name' => 'Étudiant',
                'guard_name' => 'web',
            ], */
            [
                'name' => 'ROLE_CD',
                'display_name' => 'Chef de Département',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_DELIBERATION',
                'display_name' => 'Délibération',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_RECLAMATION',
                'display_name' => 'Réclammation',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_SECRETAIRE DES DEPARTEMENTS',
                'display_name' => 'Secrétaire des départements',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_EVALUATION',
                'display_name' => 'Évaluation',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_PRESENCE',
                'display_name' => 'Présence',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_PERSONNEL',
                'display_name' => 'Personnel',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_PROGRAMMATION',
                'display_name' => 'Programmation',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_BIBLIOTHECAIRE',
                'display_name' => 'Bibliothécaire',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_ASSISTANT_PERSONNEL',
                'display_name' => 'Assistant Personnel',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_ASSISTANT_PROGRAMMATION',
                'display_name' => 'Assistant Programmation',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_INSCRIPTION',
                'display_name' => 'Service Inscription',
                'guard_name' => 'web',
            ],
            [
                'name' => 'ROLE_RESULTAT',
                'display_name' => 'Résulat',
                'guard_name' => 'web',
            ],
            // [
            //     'name' => 'Comptabilité',
            //     'display_name' => 'Service Comptabilité',
            //     'guard_name' => 'web',
            // ],
            // [
            //     'name' => 'Programmation',
            //     'display_name' => '',
            //     'guard_name' => 'web',
            // ],
            // [
            //     'name' => 'Assistant Programmation',
            //     'display_name' => '',
            //     'guard_name' => 'web',
            // ],
            // [
            //     'name' => 'Personnel',
            //     'guard_name' => 'web',
            // ],
            // [
            //     'name' => 'Assistant Personnel',
            //     'guard_name' => 'web',
            // ],


            // [
            //     'name' => 'Maitre Memoire',
            //     'guard_name' => 'web',
            // ],
            // [
            //     'name' => 'Enseignant',
            //     'guard_name' => 'web',
            // ],


        ];

        foreach ($roles as $role) {

            $currentRole = Role::create([
                'name' => $role['name'],
                'display_name' => $role['display_name'],
                'guard_name' => $role['guard_name'],
            ]);

            if ( ($role['name'] == 'ROLE_CD') || $role['name']=='ROLE_ADMINISTRATEUR' || $role['name']=='ROLE_MANAGER')  {
                $user = User::create([
                    'nom' => 'User',
                    'prenom' => $role['display_name'],
                    'email' => 'user' . strtolower(str_replace(['ROLE_', '_', ' '], '', $role['name'])) . '@uac.bj',
                    'ufr_id' => 1,
                    'departement_id' => 1,
                    'password' => Hash::make('Eneam@2025'),
                    'email_verified_at' => '2022-01-02 17:04:58',
                    'avatar' => '',
                    'created_at' => now(),
                    'classe_id'=> 1
                ]);
            } else {
                $user = User::create([
                    'nom' => 'User',
                    'prenom' => $role['display_name'],
                    'email' => 'user' . strtolower(str_replace(['ROLE_', '_', ' '], '', $role['name'])) . '@uac.bj',
                    'ufr_id' => 1,
                    'password' => Hash::make('Eneam@2025'),
                    'email_verified_at' => '2022-01-02 17:04:58',
                    'avatar' => '',
                    'created_at' => now()
                ]);
            }
            $user->assignRole($currentRole->name);
        }
    }
}
