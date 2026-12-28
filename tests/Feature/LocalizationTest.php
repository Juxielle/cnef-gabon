<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_pages_include_translated_content_and_accessible_labels(): void
    {
        $this->seed();
        $this->withSession(['locale' => 'en']);
        foreach ([
            '/' => 'Animated Gabonese flag',
            '/acteurs' => 'Commercial banks',
            '/agrements' => 'Licence application review process',
            '/suivi-agrement' => 'Registered business name',
            '/veille-reglementaire' => 'Download text',
            '/barometre-economique' => 'Trade balance',
            '/etudes' => 'Asset growth',
            '/education-financiere' => 'Fraud prevention',
            '/actualites' => 'CNEF press releases',
            '/actualites?tab=veille' => 'Digital economy',
            '/liens-utiles' => 'Visit website',
            '/mediation-financiere' => 'Strict confidentiality',
            '/admin/login' => 'Sign in to your account',
        ] as $url => $label) {
            $this->get($url)->assertOk()->assertSee('<html lang="en">', false)->assertSee($label);
        }

        $this->get('/suivi-agrement')->assertSee('value="Bureau de change"', false)
            ->assertSee('Currency exchange office');
        $this->postJson('/assistant/message', ['message' => 'Submit a complaint'])
            ->assertOk()->assertJsonPath('action.label', 'Explore mediation');
    }

    public function test_admin_locale_preserves_user_text_and_can_switch_back(): void
    {
        $this->seed();
        $this->actingAs(User::first())->withSession(['locale' => 'en']);
        $message = ContactMessage::create([
            'nom' => 'Accueil', 'email' => 'test@example.com', 'objet' => 'Agréments', 'message' => 'Études',
        ]);

        $this->get('/admin')->assertOk()->assertSee('Dashboard')->assertSee('Request tracking');
        $this->get('/admin/liens')->assertOk()->assertSee('Page 1 of 2')->assertSee('Next');
        $this->get('/admin/messages/'.$message->id)->assertOk()->assertSee('Mark as processed')
            ->assertSee('Accueil')->assertSee('Études');
        $this->get('/langue/fr');
        $this->get('/admin')->assertSee('Tableau de bord')->assertSee('Suivi des demandes');
    }

    public function test_english_errors_do_not_translate_submitted_form_values(): void
    {
        $this->withSession(['locale' => 'en'])->from('/')->post('/contact', ['message' => 'Accueil']);
        $this->get('/')->assertOk()->assertSee('Please enter your name.')
            ->assertSee('>Accueil</textarea>', false);
    }

    public function test_french_is_the_default_public_locale(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="fr">', false)
            ->assertSee('Accueil');
    }

    public function test_a_visitor_can_switch_to_english_and_keep_the_choice(): void
    {
        $this->from('/')
            ->get(route('locale.switch', 'en'))
            ->assertRedirect('/');

        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Home')
            ->assertSee('Economic monitor');
    }

    public function test_an_unsupported_locale_is_rejected(): void
    {
        $this->get('/langue/de')->assertNotFound();
    }
}
