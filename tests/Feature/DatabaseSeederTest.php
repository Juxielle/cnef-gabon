<?php

namespace Tests\Feature;

use App\Models\Acteur;
use App\Models\SecteurEconomique;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_reseeding_preserves_existing_accounts_and_edited_content(): void
    {
        $admin = User::factory()->create(['email' => 'admin@cnef.ga']);
        $original = $admin->fresh()->getAttributes();

        $this->artisan('db:seed --force')->assertSuccessful();
        $this->assertTrue(SecteurEconomique::where('slug', 'macro')->exists());
        $this->assertSame(1, DB::table('lien_utiles')->where('nom', 'GIMAC')->count());
        $this->assertDatabaseHas('lien_utiles', ['nom' => 'CNEF Cameroun']);
        $actor = Acteur::firstOrFail();
        $actor->update(['nom' => 'Libellé personnalisé']);

        DB::enableQueryLog();
        $this->artisan('db:seed --force')->assertSuccessful();
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        foreach ($queries as $query) {
            $this->assertDoesNotMatchRegularExpression('/^\s*(insert|update|delete|truncate)\b/i', $query['query']);
        }
        $this->assertDatabaseCount('users', 1);
        $this->assertSame($original, $admin->fresh()->getAttributes());
        $this->assertSame('Libellé personnalisé', $actor->fresh()->nom);
    }
}
