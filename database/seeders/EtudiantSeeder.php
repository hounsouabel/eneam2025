<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Etudiant;
use App\Models\Classe;

class EtudiantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $classe = Classe::first();

        if (!$classe) {
            $this->command->info('Aucune classe trouvée. Veuillez créer une classe avant d\'exécuter le seeder EtudiantSeeder.');
            return;
        }

        //Modifiez les emails afin de tester
        $etudiants = [
            [
                'matricule' => '21363924',
                'nom' => 'SEFOU',
                'prenoms' => 'Mouzahim Worou',
                'email' => 'justeahoyo@gmail.com',
                'date_naissance' => '2002-11-13',
                'lieu_naissance' => 'Bembèrèkè',
                'sexe' => 'M',
                'telephone' => '64829690',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-12',
                'classe_id' => $classe->id,
            ],
            [
                'matricule' => '15065021',
                'nom' => 'SENOU',
                'prenoms' => 'Djaou Delphin',
                'email' => 'williamahoyo@gmail.com',
                'date_naissance' => '2003-08-07',
                'lieu_naissance' => 'Porto Novo',
                'sexe' => 'M',
                'telephone' => '97524094',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-26',
                'classe_id' => $classe->id,
            ],
            [
                'matricule' => '10967323',
                'nom' => 'HOUNSOU',
                'prenoms' => 'Médéwalé Mariel Jacquelin',
                'email' => 'marcellachanhoun6@gmail.com',
                'date_naissance' => '2002-11-28',
                'lieu_naissance' => 'Cotonou',
                'sexe' => 'M',
                'telephone' => '97018132',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-13',
                'classe_id' => $classe->id,
            ],
             [
                'matricule' => '10012345',
                'nom' => 'Etudiant',
                'prenoms' => '°1',
                'email' => 'etudiant1@gmail.com',
                'date_naissance' => '2002-11-28',
                'lieu_naissance' => 'Cotonou',
                'sexe' => 'M',
                'telephone' => '95018132',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-14',
                'classe_id' => 3,
            ],
             [
                'matricule' => '10012346',
                'nom' => 'Etudiant',
                'prenoms' => '°2',
                'email' => 'etudiant2@gmail.com',
                'date_naissance' => '2002-11-28',
                'lieu_naissance' => 'Cotonou',
                'sexe' => 'M',
                'telephone' => '95018432',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-14',
                'classe_id' => 3,
            ],
            [
                'matricule' => '10012347',
                'nom' => 'Happy',
                'prenoms' => 'Man',
                'email' => 'fxmakerman@gmail.com',
                'date_naissance' => '2002-11-28',
                'lieu_naissance' => 'Cotonou',
                'sexe' => 'M',
                'telephone' => '95018432',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-15',
                'classe_id' => 3,
            ],
            [
                'matricule' => '12221823',
                'nom' => 'HOUNSOU',
                'prenoms' => 'Abel',
                'email' => 'hounsouabel24@gmail.com',
                'date_naissance' => '2005-08-05',
                'lieu_naissance' => 'Cotonou',
                'sexe' => 'M',
                'telephone' => '58187442',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-15',
                'classe_id' => 5,
            ],
            [
                'matricule' => '11111111',
                'nom' => 'HOUNSOU',
                'prenoms' => 'Boze',
                'email' => 'boze5511@gmail.com',
                'date_naissance' => '2005-08-05',
                'lieu_naissance' => 'Cotonou',
                'sexe' => 'M',
                'telephone' => '41120209',
                'nationalite' => 'BJ',
                'annee_etude' => '2024-2025',
                'date_validation' => '2025-03-15',
                'classe_id' => 5,
            ],
            
        ];

        foreach ($etudiants as $etudiantData) {
            Etudiant::updateOrCreate(
                ['matricule' => $etudiantData['matricule']],
                $etudiantData
            );
        }
    }
}
