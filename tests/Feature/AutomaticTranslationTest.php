<?php

namespace Tests\Feature;

use App\Models\Annonce;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Process;
use Tests\TestCase;

class AutomaticTranslationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config(['locales.automatic' => true]);
    }

    public function test_new_and_updated_content_is_translated_and_cached_by_source(): void
    {
        $calls = [];
        Process::fake(function ($process) use (&$calls) {
            $texts = json_decode($process->input, true);
            $calls[] = $texts;

            return Process::result(output: json_encode(array_map(fn ($text) => match ($text) {
                'Les agences sont ouvertes.' => 'Branches are open.',
                'Les agences sont fermées.' => 'Branches are closed.',
                default => $text,
            }, $texts)));
        });

        $announcement = Annonce::create([
            'titre' => 'Accueil', 'niveau' => 'urgent', 'published' => true,
            'message' => 'Les agences sont ouvertes.', 'ordre' => 1,
        ]);
        $this->get('/')->assertSee('Les agences sont ouvertes.');
        $this->assertEmpty($calls);

        $this->withSession(['locale' => 'en']);
        $this->get('/')->assertSee('Branches are open.')->assertSee('Home');
        $this->get('/')->assertSee('Branches are open.');
        $announcement->update(['message' => 'Les agences sont fermées.']);
        $this->get('/')->assertSee('Branches are closed.')->assertDontSee('Branches are open.');
        $this->assertSame([['Les agences sont ouvertes.'], ['Les agences sont fermées.']], $calls);
        $this->assertSame('Les agences sont fermées.', $announcement->fresh()->message);
    }

    public function test_templates_and_attributes_are_translated_without_altering_code_or_inputs(): void
    {
        \Illuminate\Support\Facades\Route::middleware('web')->get('/translation-test', fn () => response(
            '<meta name="csrf-token" content="Ne pas modifier"><p>Une nouveauté</p>'.
            '<input value="Ne pas modifier" placeholder="Une nouveauté"><textarea>Ne pas modifier</textarea>'.
            '<script>window.test = "Ne pas modifier";</script><span translate="no">Ne pas modifier</span>'
        ));
        $calls = [];
        Process::fake(function ($process) use (&$calls) {
            $calls[] = json_decode($process->input, true);

            return Process::result(output: '["New <item>"]');
        });

        $this->withSession(['locale' => 'en'])->get('/translation-test')
            ->assertSee('<p>New &lt;item&gt;</p>', false)
            ->assertSee('value="Ne pas modifier" placeholder="New &lt;item&gt;"', false)
            ->assertSee('<textarea>Ne pas modifier</textarea>', false)
            ->assertSee('window.test = "Ne pas modifier";', false);
        $this->assertSame([['Une nouveauté']], $calls);
    }

    public function test_unavailable_engine_keeps_the_source_and_retries_later(): void
    {
        Annonce::create([
            'titre' => 'Accueil', 'niveau' => 'urgent', 'published' => true,
            'message' => 'Une nouvelle formation', 'ordre' => 1,
        ]);
        $this->withSession(['locale' => 'en']);
        Process::fake(fn () => Process::result(exitCode: 1));
        $this->get('/')->assertOk()->assertSee('Une nouvelle formation')->assertSee('Home');
        Process::fake(fn () => Process::result(output: '["A new course"]'));
        $this->get('/')->assertSee('A new course');
    }
}
