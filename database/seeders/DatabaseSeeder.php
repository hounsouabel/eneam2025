<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class DatabaseSeeder extends Seeder
{
    protected $toTruncate = ['cours'];
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        
            $this->call(AnneeSeeder::class);
            $this->call(UniversiteSeeder::class);
            $this->call(UfrSeeder::class);
            $this->call(DepartementSeeder::class);
            $this->call(CycleSeeder::class);
            $this->call(FiliereSeeder::class);
            $this->call(ClasseSeeder::class);
            $this->call(RoleSeeder::class);
            $this->call(UserSeeder::class);
            $this->call(UeSeeder::class);
            $this->call(EcueSeeder::class);
            $this->call(BanqueSeeder::class);
            $this->call(GradeSeeder::class);
            $this->call(StatusSeeder::class);
            $this->call(SessionsSoutenanceSeeder::class);
            $this->call(TestSeeder::class);
            $this->call(CoursSeeder::class);  
            $this->call(SalleSeeder::class);
            $this->call(EvaluationSeeder::class);
            //$this->call(ProgrammationSeeder::class);
            // pour les tests
            $this->call(TestProjetsSeeder::class);
            $this->call(ParametreSeeder::class);
            $this->call([
                EtudiantSeeder::class,
                SessionPresenceSeeder::class,
            ]);
            $this->call(SoumissionSeeder::class);

            $this->command->info('Tous les seeders ont été exécutés avec succès.');

       

    }
}
