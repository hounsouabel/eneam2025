<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Evaluation;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Evaluation::create([
            'titre' => 'Evaluation du cours numero 1',
            'description' => 'Description de l\'evaluation',
            'date_expireation' => now()->addDays(14),
            'cour_id' => 1,
        ]);
    }
}
