<?php

namespace Database\Seeders;

use App\Models;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@cnef.ga'], fn () => [
            'name' => 'Administrateur CNEF',
            'email_verified_at' => now(),
            'password' => Hash::make('CnefGabon2025!'),
        ]);

        // Les données initiales ne doivent pas rétablir des contenus renommés ou supprimés.
        $seeders = [
            Models\Acteur::class => ActeurSeeder::class,
            Models\TexteReglementaire::class => TexteReglementaireSeeder::class,
            Models\Etude::class => EtudeSeeder::class,
            Models\Actualite::class => ActualiteSeeder::class,
            Models\VeilleInnovation::class => VeilleInnovationSeeder::class,
            Models\SecteurEconomique::class => SecteurEconomiqueSeeder::class,
            Models\BaroKpi::class => BaroKpiSeeder::class,
            Models\MediationKpi::class => MediationKpiSeeder::class,
            Models\MediationLitige::class => MediationLitigeSeeder::class,
            Models\MediationSaisineTrimestre::class => MediationSaisineTrimestreSeeder::class,
            Models\MediationEtablissement::class => MediationEtablissementSeeder::class,
        ];

        foreach ($seeders as $model => $seeder) {
            if ($model::query()->doesntExist()) {
                DB::transaction(fn () => $this->call($seeder));
            }
        }

        // Une migration ajoute déjà GIMAC sur une installation neuve.
        if (Models\LienUtile::where('nom', '!=', 'GIMAC')->doesntExist()) {
            DB::transaction(fn () => $this->call(LienUtileSeeder::class));
        }
    }
}
