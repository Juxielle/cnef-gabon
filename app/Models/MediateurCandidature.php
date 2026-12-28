<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediateurCandidature extends Model
{
    public const BRANCHES = [
        'Branche 1 — Crédit, Microfinance & Paiement' => 'COBAC / BEAC',
        "Branche 2 — Compagnies d'assurance" => 'CIMA / CRCA / DGA',
        'Branche 3 — Intermédiaires de marché' => 'COSUMAF',
    ];

    protected $fillable = [
        'prenom', 'nom', 'email', 'telephone', 'branche',
        'lettre_motivation', 'pieces_jointes', 'statut',
    ];

    protected $casts = [
        'pieces_jointes' => 'array',
    ];
}
