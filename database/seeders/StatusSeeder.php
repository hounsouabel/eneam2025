<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agentPermanent = Status::create([
            'nom' => "Agent Permanent de l'Etat",
            'slug' => "APE"
        ]);
        $agentContractuel = Status::create([
            'nom' => "Agent Contractuel de l'Etat",
            'slug' => "ACE"
        ]);
        $fonctionnaire = Status::create([
            'nom' => "Fonctionnaire du privé",
            'slug' => "FP"
        ]);
        $agentConventione = Status::create([
            'nom' => "Agent Conventionné",
            'slug' => "AC"
        ]);
    }
}
