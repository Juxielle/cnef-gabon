<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function respond(Request $request): JsonResponse
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:800']]);
        $message = Str::lower(Str::ascii($data['message']));

        $mediationUrl = config('app.mediation_portal_url', 'http://cnef-mediation.test');

        $intents = [
            [['candidat', 'postuler', 'devenir mediateur', 'become a mediator', 'mediator application'], 'Le CNEF reçoit les candidatures de médiateurs financiers. Consultez les conditions et déposez votre dossier en ligne.', 'Candidature médiateur', route('mediation.candidature')],
            [['suivre', 'suivi dossier', 'suivi mediation', 'etat dossier', 'code confidentiel', 'reference saisine', 'track', 'tracking', 'case status', 'confidential code'], "Le suivi des dossiers de médiation (format MF-YYYY-XXXXXX) s'effectue en direct sur le portail officiel de la Médiation Financière.", 'Suivre mon dossier', $mediationUrl.'/suivi'],
            [['mediation', 'litige', 'plainte', 'reclamation', 'fraude', 'compte bloque', 'dispute', 'complaint', 'fraud', 'blocked account'], "La médiation financière du CNEF est un dispositif gratuit destiné à faciliter le règlement amiable des litiges avec un établissement financier. Consultez notre page de présentation ou accédez au portail dédié.", 'Découvrir la médiation', route('mediation.index')],

            [['agrement', 'autorisation', 'licence', 'creer une banque', 'etablissement financier', 'license', 'authorisation', 'authorization', 'start a bank'], "Le CNEF instruit les dossiers d’agrément et transmet son avis à l’autorité compétente selon l’activité : COBAC, COSUMAF ou Ministère des Finances. La rubrique Agréments présente les catégories concernées et les étapes de la procédure.", 'Consulter les agréments', route('agrements.index')],
            [['reglement', 'loi', 'texte', 'cobac', 'cemac', 'cosumaf', 'cima', 'lbc', 'teg', 'regulation', 'regulatory', 'law', 'aml'], "La veille réglementaire rassemble les principaux textes applicables au secteur financier gabonais : règlements CNEF et COBAC, marchés financiers, assurances, LBC/FT et tarification.", 'Voir les textes', route('veille.index')],
            [['barometre', 'indicateur', 'economie', 'economique', 'statistique', 'secteur', 'pib', 'monitor', 'indicator', 'economic', 'economy', 'statistics', 'sector', 'gdp'], "Le baromètre économique présente les indicateurs du Gabon et une lecture par secteur d’activité. Vous pouvez y consulter les KPI, tendances et données sectorielles disponibles.", 'Ouvrir le baromètre', route('barometre.index')],
            [['etude', 'rapport', 'publication', 'document', 'analyse', 'research', 'study', 'studies', 'report', 'analysis'], "Les études, rapports et notes d’analyse du CNEF sont regroupés dans la rubrique Études et publications.", 'Voir les publications', route('etudes.index')],
            [['education', 'budget', 'epargne', 'credit', 'arnaque', 'mobile money', 'fintech', 'savings', 'scam', 'investing'], "L’espace Éducation financière propose des ressources sur le budget, l’épargne, le crédit, l’investissement, la prévention des arnaques et l’usage sécurisé du mobile money.", 'Découvrir les ressources', route('education.index')],
            [['acteur', 'banque', 'assurance', 'microfinance', 'paiement', 'supervise', 'institution', 'bank', 'insurance', 'payment'], "Le CNEF suit plusieurs catégories d’acteurs financiers : établissements de crédit, services de paiement, assurances, microfinance et intermédiaires de marché. La liste est consultable par catégorie.", 'Voir les acteurs', route('acteurs.index')],
            [['contact', 'telephone', 'email', 'adresse', 'horaire', 'ouvert', 'localisation', 'phone', 'address', 'hours', 'open', 'location'], "Le Secrétariat Général du CNEF est situé à la Direction Nationale de la BEAC, Boulevard Triomphal à Libreville. Il est joignable au +241 11 72 20 00 ou à contact@cnef.ga, du lundi au vendredi de 7h30 à 16h30.", 'Accéder au formulaire', route('home').'#contact'],
            [['actualite', 'nouvelle', 'innovation', 'ia', 'crypto', 'cbdc', 'finance verte', 'news', 'green finance', 'artificial intelligence'], "La rubrique Actualités réunit les communications du CNEF et une veille sur les innovations financières : fintech, politique monétaire, IA, finance verte et actifs numériques.", 'Voir les actualités', route('actualites.index')],
        ];

        $english = app()->isLocale('en') ? trans('assistant') : [];
        foreach ($intents as [$terms, $answer, $label, $url]) {
            if (collect($terms)->contains(fn (string $term) => str_contains($message, $term))) {
                [$answer, $label] = $english[$terms[0]] ?? [$answer, $label];

                return response()->json(compact('answer') + ['action' => compact('label', 'url')]);
            }
        }

        return response()->json([
            'answer' => $english['fallback'] ?? "Je n’ai pas identifié précisément votre demande. Je peux vous orienter sur la médiation, les agréments, la réglementation, les acteurs financiers, le baromètre économique, les publications ou les coordonnées du CNEF. Pour une réponse officielle à un cas particulier, utilisez le formulaire de contact.",
            'action' => ['label' => $english['contact_label'] ?? 'Contacter le CNEF', 'url' => route('home').'#contact'],
        ]);
    }
}
