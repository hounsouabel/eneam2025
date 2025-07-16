<?php

namespace Database\Seeders;

use App\Models\GestionMemoires\SessionsSoutenance;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SessionsSoutenanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SessionsSoutenance::create([
            'nom' => "Session de Juillet 2025 Licence",
            //'date_debut_session' => Carbon::parse("{$currentYear}-09-01"), 
            //'date_fin_session' => Carbon::parse("{$currentYear}-09-30"), 
            'date_debut_depot_memoire' => Carbon::parse("2025-07-16"), 
            'date_fin_depot_memoire' => Carbon::parse("2025-07-23"),
            'annee_id' => 2,
            'cycle_id' => 1,
        ]);
    }
}
