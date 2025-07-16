<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        
$userInscription = User::firstOrCreate(
    ['email' => 'abalo.jean@uac.bj'],
    [
        'nom' => 'ABALO',
        'prenom' => 'JEAN',
        'ufr_id' =>3,
        'password' => Hash::make('AJEneam@2024'),
        'email_verified_at' => '2022-01-02 17:04:58',
        'created_at' => now(),
    ]
);

        // 3. Assigne le rôle à l'utilisateur
        $userInscription->assignRole('ROLE_INSCRIPTION');
        // $administrateur = User::create([
        //     'nom' => 'COMLAN',
        //     'prenom' => 'Maurice',
        //     'email' => 'maurice.comlan@uac.bj',
        //     'ufr_id' => 1,
        //     'password' => Hash::make('CMEneam@2024'),
        //     'email_verified_at'=>'2022-01-02 17:04:58',
        //     //'avatar' => 'avatar-1.jpg',
        //     'created_at' => now()
        // ]);

        // $administrateur->assignRole('Evaluation');

        // $manager = User::create([
        //     'nom' => 'AKODJENOU',
        //     'prenom' => 'Hervé',
        //     'email' => 'akodjenouherve13@gmail.com',
        //     'ufr_id' => 1,
        //     'password' => Hash::make('Eneam@2024'),
        //     'email_verified_at'=>'2022-01-02 17:04:58',
        //     //'avatar' => 'avatar-1.jpg',
        //     'created_at' => now()
        // ]);

        // $manager->assignRole('Manager');
        // $manager->assignRole('Ufr');

        // $cd = User::create([
        //     'nom' => 'SENOU',
        //     'prenom' => 'Barthélémy',
        //     'email' => 'senou@uac.bj',
        //     'ufr_id' => 1,
        //     'departement_id' => 1,
        //     'password' => Hash::make('Eneam@2024'),
        //     'email_verified_at'=>'2022-01-02 17:04:58',
        //     //'avatar' => 'avatar-1.jpg',
        //     'created_at' => now()
        // ]);

        // $cd->assignRole('Chef de Département');
        // $cd->assignRole('Ufr');

        // $personnel = User::create(['nom' => 'Personnel',
        // 'prenom' => 'UAC',
        // 'email' => 'personnel@eneam.bj',
        // 'ufr_id' => 1,
        // 'password' => Hash::make('Eneam@2024'),
        // 'email_verified_at'=>'2022-01-02 17:04:58',
        // //'avatar' => 'avatar-1.jpg',
        // 'created_at' => now(),]);

        // $personnel->assignRole('Personnel');
        // $personnel->assignRole('Ufr');

        // $assistantpersonnel = User::create(['nom' => 'Personnel',
        // 'prenom' => 'Assisstant',
        // 'email' => 'assistant.personnel@eneam.bj',
        // 'ufr_id' => 1,
        // 'password' => Hash::make('Eneam@2024'),
        // 'email_verified_at'=>'2022-01-02 17:04:58',
        // //'avatar' => 'avatar-1.jpg',
        // 'created_at' => now(),]);

        // $assistantpersonnel->assignRole('Assistant Personnel');
        // $assistantpersonnel->assignRole('Ufr');

        // $programmation = User::create(['nom' => 'Programmation',
        // 'prenom' => 'ENEAM',
        // 'email' => 'programmation@uac.bj',
        // 'ufr_id' => 1,
        // 'password' => Hash::make('Eneam@2024'),
        // 'email_verified_at'=>'2022-01-02 17:04:58',
        // //'avatar' => 'avatar-1.jpg',
        // 'created_at' => now(),]);

        // $programmation->assignRole('Programmation');
        // $programmation->assignRole('Ufr');

        // $assistant = User::create(['nom' => 'Programmation',
        // 'prenom' => 'Assistant',
        // 'email' => 'assistant.programmation@uac.bj',
        // 'ufr_id' => 1,
        // 'password' => Hash::make('Eneam@2024'),
        // 'email_verified_at'=>'2022-01-02 17:04:58',
        // //'avatar' => 'avatar-1.jpg',
        // 'created_at' => now(),]);

        // $assistant->assignRole('Assistant Programmation');
        // $assistant->assignRole('Ufr');


        // $responsable = User::create(['nom' => 'Responsable',
        // 'prenom' => 'AIP',
        // 'email' => 'responsable@eneam.bj',
        // 'classe_id' => 1,
        // 'ufr_id' => 1,
        // 'password' => Hash::make('Eneam@2024'),
        // 'email_verified_at'=>'2022-01-02 17:04:58',
        // //'avatar' => 'avatar-1.jpg',
        // 'created_at' => now(),]);

        // $responsable->assignRole('Responsable');

        // // Création d'un étudiant pour les tests de délibération
        // $etudiant = User::create([
        //     'nom' => 'ETUDIANT',
        //     'prenom' => 'Test',
        //     'email' => 'etudiant.test@etu.uac.bj',
        //     'matricule' => '1096223',
        //     'classe_id' => 1,
        //     'ufr_id' => 1,
        //     'password' => Hash::make('Etudiant@2024'),
        //     'email_verified_at' => '2022-01-02 17:04:58',
        //     'created_at' => now(),
        // ]);

        // $etudiant->assignRole('Responsable');

         // Création d'un user pour la partie Delibération
         $etudiant = User::create([
            'nom' => 'Deliberation',
            'prenom' => 'Eneam',
            'email' => 'deliberation@eneam.bj',
            'classe_id' => 1,
            'ufr_id' => 1,
            'password' => Hash::make('Deliberation@2025'),
            'email_verified_at' => '2022-01-02 17:04:58',
            'created_at' => now(),
        ]);

        $etudiant->assignRole('ROLE_DELIBERATION');

    }
}
