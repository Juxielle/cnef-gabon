<?php

namespace App\Http\Controllers;

use App\Models\Annonce;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            ['v' => '9', 'l' => "Catégories d'acteurs réglementés"],
            ['v' => '120+', 'l' => 'Entités supervisées'],
            ['v' => '340+', 'l' => 'Dossiers de médiation'],
            ['v' => '35+', 'l' => 'Études économiques publiées'],
            ['v' => '18', 'l' => 'Provinces couvertes'],
        ];

        $slides = [
            ['image' => 'economie-gabonaise/agro-industrie.jpg', 'alt' => 'Régimes de palmier à huile devant une usine', 'tag' => 'Agriculture et agro-industrie — La transformation du palmier à huile'],
            ['image' => 'economie-gabonaise/banques.jpg', 'alt' => 'Façade d’une agence BGFIBank', 'tag' => 'Banques et finance — L’accès aux services bancaires'],
            ['image' => 'economie-gabonaise/port.jpg', 'alt' => 'Terminal portuaire et rangées de conteneurs', 'tag' => 'Commerce et infrastructures — Le transport maritime de marchandises'],
            ['image' => 'economie-gabonaise/zone-industrielle.png', 'alt' => 'Vue aérienne d’une zone industrielle et de ses entrepôts', 'tag' => 'Commerce et infrastructures — Les zones industrielles'],
            ['image' => 'economie-gabonaise/exploitation-forestiere.png', 'alt' => 'Ouvriers et engins dans un parc à grumes', 'tag' => 'Exploitation forestière — La manutention des grumes'],
            ['image' => 'economie-gabonaise/industrie-du-bois.png', 'alt' => 'Ouvriers près d’une presse dans une usine de transformation du bois', 'tag' => 'Industrie du bois — La transformation en usine'],
            ['image' => 'economie-gabonaise/extraction-miniere.jpg', 'alt' => 'Chargeuse et camion sur un site minier', 'tag' => 'Mines et manganèse — L’extraction du minerai'],
            ['image' => 'economie-gabonaise/services-financiers.png', 'alt' => 'Montage de rendez-vous et d’échanges entre professionnels de la finance', 'tag' => 'Finance et inclusion financière — Le conseil et l’accompagnement'],
            ['image' => 'economie-gabonaise/plateformes-petrolieres.jpg', 'alt' => 'Plateformes pétrolières et navire en mer', 'tag' => 'Pétrole et hydrocarbures — La production en mer'],
            ['image' => 'economie-gabonaise/installations-petrolieres.jpg', 'alt' => 'Équipe en casque au milieu d’installations industrielles', 'tag' => 'Pétrole et hydrocarbures — Les installations de production'],
            ['image' => 'economie-gabonaise/forage.jpg', 'alt' => 'Technicien devant une tour de forage', 'tag' => 'Pétrole et hydrocarbures — Les opérations de forage'],
            ['image' => 'economie-gabonaise/tourisme.jpg', 'alt' => 'Éléphants sur une plage au coucher du soleil', 'tag' => 'Tourisme et économie verte — La découverte du littoral et de sa faune'],
        ];

        $members = collect([
            'M. MINKO Thierry',
            'Mme MVONO Pierrette',
            'M. NGUEMA NGUEMA Sosthène',
            'M. SANA BANGUI Yvon',
            'M. ONDELE Marcel',
            'M. MAPANGOU Guy Bertrand',
            'M. MANGUE AYINGONO Salvatore',
            'M. BANGA NTOLO Louis',
            'M. OTOLI Christian Rodrigue',
            'M. ABOUNA Luther',
            'M. NGOLO ALINI Jean Baptiste',
            "M. ONDO METO'O Symolin",
            'M. KOUAKOUA Claude Alain',
            'M. BIKALOU Jean Baptiste',
            'M. PAMBOU Serge Maurice',
            'M. ASSOUMOU ELLA Giscard',
            'M. NDJEBI Dimitri Kevin',
            'M. NTOKO Pierre Marie',
            'M. GAMBIGHA Ulrich',
            'M. MOUSSIROU Stephen',
            'M. OBIANG OBIANG Jean Robert',
            'Mme BARRO Aïssatou',
            "M. EBANG ABA'A Rudy",
            'M. NZDENGUE MBOMBA Gildas',
            'M. BISSIELOU Rodrigue',
        ])->map(fn (string $name, int $index) => [
                'name' => $name,
                'image' => 'members/member-'.($index + 1).'.png',
                'alt' => $name,
            ]);

        $annonces = Annonce::active()
            ->orderBy('ordre')
            ->orderByDesc('starts_at')
            ->get();

        return view('pages.home', compact('stats', 'slides', 'members', 'annonces'));
    }
}
