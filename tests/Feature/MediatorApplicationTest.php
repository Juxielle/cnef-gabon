<?php

namespace Tests\Feature;

use App\Models\MediateurCandidature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediatorApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_mediation_menu_links_to_the_presentation_and_application(): void
    {
        $this->get('/mediation-financiere')->assertOk()->assertSeeInOrder([
            'nav-dd-menu-mediation', route('mediation.index'), route('mediation.candidature'),
        ], false);
        $this->get(route('mediation.candidature'))->assertOk()->assertSee('Devenir Médiateur Financier')
            ->assertSee('Transmettre mon dossier de candidature');
        $this->withSession(['locale' => 'en'])->get(route('mediation.candidature'))
            ->assertOk()->assertSee('Become a financial mediator')->assertSee('Submit my application');
    }

    public function test_application_and_private_files_are_managed_by_cnef(): void
    {
        Storage::fake('local');
        $this->post(route('mediation.candidature.store'), [
            'prenom' => 'Anne',
            'nom' => 'Ondo',
            'email' => 'anne@example.com',
            'branche' => array_key_first(MediateurCandidature::BRANCHES),
            'lettre_motivation' => 'Mon parcours',
            'statut' => 'retenue',
            'pieces' => [UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf')],
        ])->assertRedirect(route('mediation.candidature'))->assertSessionHas('success');

        $item = MediateurCandidature::sole();
        $this->assertSame('recue', $item->statut);
        Storage::disk('local')->assertExists($item->pieces_jointes[0]);
        $download = route('admin.candidatures.download', [$item, 0]);
        $this->get($download)->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create());
        $this->get('/admin/candidatures')->assertOk()->assertSee('Ondo');
        $this->get(route('admin.candidatures.show', $item))->assertOk()->assertSee('Mon parcours');
        $this->get($download)->assertDownload();
        $this->patch(route('admin.candidatures.status', $item), ['statut' => 'en_examen'])
            ->assertRedirect(route('admin.candidatures.show', $item));
        $this->assertSame('en_examen', $item->fresh()->statut);
    }

    public function test_invalid_applications_are_rejected_before_files_are_saved(): void
    {
        Storage::fake('local');
        $this->post(route('mediation.candidature.store'), [
            'branche' => 'Autre',
            'pieces' => [
                UploadedFile::fake()->create('cv.pdf', 15361, 'application/pdf'),
                UploadedFile::fake()->create('test.txt', 2, 'text/plain'),
            ],
        ])->assertSessionHasErrors(['prenom', 'nom', 'email', 'branche', 'pieces.0', 'pieces.1']);
        $this->assertDatabaseCount('mediateur_candidatures', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }
}
