<?php

namespace Database\Seeders;

use App\Models\GestionMemoires\Entreprise;
use App\Models\GestionMemoires\Stage;
use App\Models\GestionMemoires\Memoire;

use App\Model\GestionMemoires\Binome;
use App\Models\Etudiant;
use App\Models\Exercer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use App\Models\Annee;

class TestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create('fr_FR');

        // Ensure roles exist
        Role::firstOrCreate(['name' => 'ROLE_ENSEIGNANT', 'display_name' => 'Enseignant']);
        Role::firstOrCreate(['name' => 'ROLE_ETUDIANT', 'display_name' => 'Étudiant']);

        // Fetch existing data from external tables
        $ufrIds = \App\Models\Ufr::pluck('id')->toArray();
        $departementIds = \App\Models\Departement::pluck('id')->toArray();
        $classeIds = \App\Models\Classe::pluck('id')->toArray();
        $gradeIds = \App\Models\Grade::pluck('id')->toArray();
        $banqueIds = \App\Models\Banque::pluck('id')->toArray();
        $statusIds = \App\Models\Status::pluck('id')->toArray();

        // Seed 20 teachers
        $teachers = [];

        // Noms africains
        $nomsAfricains = [
            'KOUAME', 'TRAORE', 'KONE', 'OUATTARA', 'DIALLO', 'DIABATE', 'SANGARE', 'COULIBALY',
            'BARRY', 'CAMARA', 'TOURE', 'SIDIBE', 'KEITA', 'DEMBELE', 'OUEDRAOGO', 'SOME',
            'KABORE', 'SAWADOGO', 'COMPAORE', 'ZONGO', 'TAPSOBA', 'NACRO', 'BAMBARA', 'ILBOUDO',
            'AGBODJAN', 'AKPOVI', 'DOSSOU', 'HOUNSOU', 'ADJOVI', 'KPODA', 'TOGNON', 'ZINSOU',
            'MENSAH', 'YEBOAH', 'ASANTE', 'OSEI', 'BOATENG', 'AGYEI', 'OPOKU', 'OWUSU',
            'ADEBAYO', 'OKONKWO', 'OKORO', 'NKOMO', 'BANDA', 'MWANGI', 'KIPROTICH', 'WANJIKU'
        ];

        $prenomsAfricains = [
            // Prénoms masculins
            'Kwame', 'Kofi', 'Yaw', 'Akwasi', 'Kwabena', 'Kwaku', 'Kwesi',
            'Moussa', 'Ibrahim', 'Mamadou', 'Sekou', 'Ousmane', 'Bakary', 'Lassana',
            'Amadou', 'Modibo', 'Souleymane', 'Abdoulaye', 'Cheikh', 'Omar',
            'Adama', 'Boubacar', 'Dramane', 'Brahima', 'Yacouba', 'Issiaka',
            'Koffi', 'Adjoua', 'Akissi', 'Amenan', 'Mariam', 'Fatoumata',
            // Prénoms féminins
            'Ama', 'Akosua', 'Yaa', 'Abena', 'Efua', 'Esi', 'Adjoa',
            'Aicha', 'Aminata', 'Rokia', 'Salamata', 'Hawa', 'Safiatou',
            'Kadiatou', 'Oumou', 'Ramata', 'Dienaba', 'Maimouna', 'Nana',
            'Awa', 'Coumba', 'Bineta', 'Astou', 'Ndèye', 'Khady'
        ];
        for ($i = 0; $i < 20; $i++) {
            $sexe = $faker->randomElement(['M', 'F']);
            
            // Filtrer les prénoms selon le sexe
            if ($sexe === 'M') {
                $prenomsFiltered = [
                    'Kwame', 'Kofi', 'Yaw', 'Akwasi', 'Kwabena', 'Kwaku', 'Kwesi',
                    'Moussa', 'Ibrahim', 'Mamadou', 'Sekou', 'Ousmane', 'Bakary', 'Lassana',
                    'Amadou', 'Modibo', 'Souleymane', 'Abdoulaye', 'Cheikh', 'Omar',
                    'Adama', 'Boubacar', 'Dramane', 'Brahima', 'Yacouba', 'Issiaka', 'Koffi'
                ];
            } else {
                $prenomsFiltered = [
                    'Ama', 'Akosua', 'Yaa', 'Abena', 'Efua', 'Esi', 'Adjoa',
                    'Aicha', 'Aminata', 'Rokia', 'Salamata', 'Hawa', 'Safiatou',
                    'Kadiatou', 'Oumou', 'Ramata', 'Dienaba', 'Maimouna', 'Nana',
                    'Awa', 'Coumba', 'Bineta', 'Astou', 'Ndèye', 'Khady', 'Adjoua', 'Akissi', 'Amenan', 'Mariam', 'Fatoumata'
                ];
            }
        
            $teacher = User::create([
                'nom' => $faker->randomElement($nomsAfricains),
                'prenom' => $faker->randomElement($prenomsFiltered),
                'telephone' => $faker->phoneNumber,
                'sexe' => $sexe,
                'email' => $faker->unique()->safeEmail,
                'ufr_id' => 1,
                'departement_id' => $faker->randomElement($departementIds),
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'avatar' => "",
                'remember_token' => Str::random(10),
                'slug' => Str::slug($faker->unique()->userName),
                'created_by' => null,
                'updated_by' => null,
                'deleted_by' => null,
                // Teacher-specific fields
                'npi' => $faker->unique()->numerify('NPI#####'),
                'civilite' => $sexe === 'M' 
                    ? $faker->randomElement(['Monsieur', 'Docteur', 'Professeur']) 
                    : $faker->randomElement(['Madame', 'Docteure', 'Professeure']),
                'adresse' => $faker->address,
                'compte' => $faker->bankAccountNumber,
                'ifu' => $faker->unique()->numerify('IFU#####'),
                'nationalite' => $faker->randomElement(['Béninoise', 'Burkinabè', 'Ivoirienne', 'Malienne', 'Sénégalaise', 'Togolaise', 'Ghanéenne', 'Nigériane']),
                'profession' => $faker->randomElement(['Enseignant', 'Professeur', 'Maître de Conférences']),
                'date_naissance' => $faker->dateTimeBetween('-60 years', '-30 years'),
                'lieu_naissance' => $faker->randomElement(['Cotonou', 'Porto-Novo', 'Parakou', 'Abomey', 'Natitingou', 'Kandi', 'Ouidah', 'Lokossa']),
                'status_id' => $faker->randomElement($statusIds),
                'structure_origine' => $faker->randomElement(['Université d\'Abomey-Calavi', 'Université de Parakou', 'ENSTP', 'ENEAM', 'ESGIS']),
                'corps_cames' => $faker->randomElement(['CAMES1', 'CAMES2', 'CAMES3']),
                'annee_inscription_cames' => $faker->year,
                'premiere_annee_collaboration' => $faker->year,
                'corps_fonction_publique' => $faker->randomElement(['Fonctionnaire', 'Contractuel']),
                'grade' => $faker->randomElement(['Assistant', 'Maître Assistant', 'Professeur Titulaire']),
                'indice' => $faker->numerify('IND###'),
                'nb_enfants' => $faker->numberBetween(0, 5),
                'poste_administratif' => $faker->randomElement([null, 'Directeur', 'Chef de Département']),
                'date_prise_service' => $faker->date('Y-m-d', '-10 years'),
                'diplome_recrutement' => $faker->randomElement(['Doctorat', 'Master']),
                'specialite_diplome_recrutement' => $faker->randomElement(['Informatique', 'Mathématiques', 'Physique']),
                'diplome_actuel' => $faker->randomElement(['Doctorat', 'Habilitation']),
                'specialite_diplome_actuel' => $faker->randomElement(['Informatique', 'Mathématiques', 'Physique']),
                'limite_etudiants' => $faker->numberBetween(5, 20),
                'grade_id' => $faker->randomElement($gradeIds),
                'banque_id' => $faker->randomElement($banqueIds),
            ]);
        
            $teacher->assignRole('ROLE_ENSEIGNANT');
        
            // Créer l'enregistrement dans la table exercer (comme dans ton contrôleur)
            Exercer::create([
                'user_id' => $teacher->id,
                'ufr_id' => $teacher->ufr_id, // Utiliser l'UFR de l'enseignant créé
                'annee_id' => 1, // Utiliser la fonction getAnnee() si elle existe
                'created_by' => null, // Pas d'utilisateur connecté dans le seeder
                'updated_by' => null,
            ]);
        
            $teachers[] = $teacher;
        }

        // Seed 60 students
        $students = [];
        for ($i = 0; $i < 60; $i++) {
            $student = Etudiant::create([
                'matricule' => $faker->unique()->numberBetween(10000000, 11111111),
                'nom' => $faker->lastName,
                'prenoms' => $faker->firstName,
                'email' => $faker->unique()->safeEmail,
                'date_naissance' => $faker->dateTimeBetween('-25 years', '-18 years'),
                'lieu_naissance' => $faker->city,
                'sexe' => $faker->randomElement(['M', 'F']),
                'telephone' => $faker->phoneNumber,
                'nationalite' => $faker->country,
                'classe_id' => $faker->randomElement($classeIds),
                
                /* 'ufr_id' => $faker->randomElement($ufrIds),
                'departement_id' => $faker->randomElement($departementIds),
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'avatar' => "",
                'remember_token' => Str::random(10),
                'slug' => Str::slug($faker->unique()->userName),
                'created_by' => null,
                'updated_by' => null,
                'deleted_by' => null, */
                // Student-specific fields
            ]);

            /* $student->assignRole('ROLE_ETUDIANT'); */
            $students[] = $student;
        }

        // Create binomes (30 binomes from 60 students)
        $shuffledStudents = collect($students)->shuffle();
        $binomes = [];
        for ($i = 0; $i < 30; $i += 2) {
            $binome = \App\Models\GestionMemoires\Binome::create([
                'statut_attribution' => $faker->randomElement(['en attente', 'attribué']),
                'etudiant1_id' => $shuffledStudents[$i]->id,
                'etudiant2_id' => $shuffledStudents[$i + 1]->id,
                'choix_professeur_1_id' => $faker->randomElement($teachers)->id,
                'choix_professeur_2_id' => $faker->randomElement($teachers)->id,
                'choix_professeur_3_id' => $faker->randomElement($teachers)->id,
                'maitre_memoire_attribue_id' => $faker->randomElement([null, $faker->randomElement($teachers)->id]),
                'created_by' => null,
                'updated_by' => null,
                'deleted_by' => null,
            ]);
            $binomes[] = $binome;
        }
        $etudiant1 = \App\Models\Etudiant::create([
                'matricule' => '10965123',
                'nom' => 'KANTE',
                'prenoms' => 'Merveil',
                'email' => 'kantegilchrist@gmail.com',
                'date_naissance' => '2004-08-11',
                'lieu_naissance' => 'Cotonou',
                'sexe' => 'M',
                'telephone' => '91026911',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-15',
                'classe_id' => 5,
        ]);
            
        $etudiant2 = \App\Models\Etudiant::create([
                'matricule' => '19786322',
                'nom' => 'HOUNKPATIN',
                'prenoms' => 'Estelle',
                'email' => 'senaestelle24@gmail.com',
                'date_naissance' => '2000-07-07',
                'lieu_naissance' => 'Cotonou',
                'sexe' => 'M',
                'telephone' => '91026911',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-15',
                'classe_id' => 5,
        ]);
        \App\Models\GestionMemoires\Binome::create([
                'statut_attribution' => $faker->randomElement(['en attente', 'attribué']),
                'etudiant1_id' => $etudiant1->id,
                'etudiant2_id' => $etudiant2->id,
                'choix_professeur_1_id' => $faker->randomElement($teachers)->id,
                'choix_professeur_2_id' => $faker->randomElement($teachers)->id,
                'choix_professeur_3_id' => $faker->randomElement($teachers)->id,
                'maitre_memoire_attribue_id' => $faker->randomElement([null, $faker->randomElement($teachers)->id]),
                'created_by' => null,
                'updated_by' => null,
                'deleted_by' => null,
        ]);

        // Seed 10 entreprises
        $entreprisesReal = [
            [
                'Bénin Digital',
                
            ],
            [
                'Open SI',
            ],
            [
                'KAMGOKO'
            ],
            [
                'Romas Technlogie'
            ],
            [
                'QCT Group'
            ],
            [
                'Numerica Tech'
            ],
            [
                'Techma'
            ],
            [
                'TechnoServe'
            ],
            [
                'Nautilus'
            ],
            [
                'InnovaTech'
            ],
            [
                'Almighty technology'
            ],
        ];

        $entreprises = [];
        for ($i = 0; $i < 10; $i++) {
            $entreprise = Entreprise::create([
                'nom' => $faker->company,
                'adresse' => $faker->address,
                'created_by' => null,
                'updated_by' => null,
                'deleted_by' => null,
            ]);
            $entreprises[] = $entreprise;
        }

        // Seed stages (one per student in a binome)
        foreach ($shuffledStudents->chunk(2) as $chunk) {
            if ($chunk->count() === 2) {
                $etudiant = $chunk->first();
                $entreprise = $faker->randomElement($entreprises);
                
                Stage::create([
                    'maitre_stage' => $faker->name,
                    'date_debut' => $faker->dateTimeBetween('-6 months', '-3 months'),
                    'date_fin' => $faker->dateTimeBetween('-2 months', '+1 month'),
                    'service' => $faker->randomElement(['IT', 'RH', 'Marketing', 'Finance']),
                    'contact_maitre_stage' => $faker->phoneNumber,
                    'created_by' => null,
                    'updated_by' => null,
                    'deleted_by' => null,
                    'etudiant_id' => $etudiant->id,
                    'entreprise_id' => $entreprise->id,
                    'annee_id' => 2,
                ]);
            }
        }

        
    }
}