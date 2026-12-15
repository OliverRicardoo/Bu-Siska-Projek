<?php

namespace Tests\Feature;

use App\Models\PlantAnalysis;
use App\Models\User;
use App\Services\PlantScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlantAnalysisTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/analyses')->assertRedirect('/login');
    }

    public function test_user_can_login_and_view_dashboard(): void
    {
        $this->seed();
        $user = User::where('email', 'nadia@florametrics.test')->firstOrFail();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/');

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('FloraMetrics')
            ->assertSee('Anthurium Papillilaminum Hybrid');
    }

    public function test_user_can_create_plant_analysis_with_calculated_score_and_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/analyses', [
            'researcher_name' => $user->name,
            'common_name' => 'Alocasia Frydek Variegata',
            'scientific_name' => 'Alocasia micholitziana var.',
            'category' => 'Variegata',
            'origin_region' => 'Bogor',
            'research_date' => '2026-12-15',
            'care_difficulty' => 'sedang',
            'shipping_resilience' => 'high',
            'exchange_rate_idr' => 16000,
            'local_price_min_idr' => 150000,
            'local_price_max_idr' => 250000,
            'global_price_min_usd' => 60,
            'global_price_max_usd' => 80,
            'estimated_logistics_idr' => 140000,
            'primary_marketplace' => 'Etsy',
            'global_listing_url' => 'https://etsy.com/listing/123',
            'google_trends_score' => 85,
            'trend_direction' => 'surging',
            'monthly_search_volume' => 12000,
            'keyword_competition' => 'low',
            'local_stock_status' => 'scarce',
            'workflow_status' => 'reviewed',
            'summary_analysis' => 'Permintaan pasar US meningkat tajam dengan margin bersih di atas 65%.',
            'is_watchlisted' => '1',
            'specimen_photo' => UploadedFile::fake()->image('frydek.jpg'),
        ]);

        $plant = PlantAnalysis::where('common_name', 'Alocasia Frydek Variegata')->firstOrFail();
        $response->assertRedirect(route('analyses.show', $plant));

        $this->assertEquals('strong_buy', $plant->recommendation);
        $this->assertGreaterThanOrEqual(80, $plant->viability_score);
        $this->assertTrue($plant->is_watchlisted);
        $this->assertNotNull($plant->specimen_photo_path);
        Storage::disk('public')->assertExists($plant->specimen_photo_path);
    }

    public function test_checklist_notes_compare_matrix_and_csv_export_work(): void
    {
        $this->seed();
        $user = User::where('email', 'nadia@florametrics.test')->firstOrFail();
        $plant = PlantAnalysis::firstOrFail();

        $this->actingAs($user)
            ->patch(route('analyses.checklist', $plant), [
                'workflow_status' => 'approved',
                'checklist' => ['phytosanitary_ready' => '1', 'packaging_tested' => '1'],
            ])
            ->assertRedirect();

        $plant->refresh();
        $this->assertEquals('approved', $plant->workflow_status);
        $this->assertTrue($plant->export_checklist['phytosanitary_ready']);

        $this->actingAs($user)
            ->post(route('analyses.notes.store', $plant), [
                'note_type' => 'sourcing',
                'body' => 'Supplier Bogor siap kirim 10 bibit minggu depan.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('analysis_notes', [
            'plant_analysis_id' => $plant->id,
            'note_type' => 'sourcing',
        ]);

        $this->actingAs($user)
            ->post(route('analyses.batches.store', $plant), [
                'supplier_name' => 'Greenhouse Bogor Mandiri',
                'target_qty' => 25,
                'agreed_unit_cost_idr' => 350000,
                'status' => 'planned',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('sourcing_batches', [
            'plant_analysis_id' => $plant->id,
            'supplier_name' => 'Greenhouse Bogor Mandiri',
            'target_qty' => 25,
        ]);

        $this->actingAs($user)->get(route('analyses.compare'))->assertOk()->assertSee('Perbandingan Spesimen');
        $this->actingAs($user)->get(route('analyses.matrix'))->assertOk()->assertSee('Matriks Peluang 4-Kuadran');

        $csv = $this->actingAs($user)->get(route('analyses.export'));
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', $csv->headers->get('Content-Type'));
    }

    public function test_scoring_service_distinguishes_hold_from_strong_buy(): void
    {
        $scorer = new PlantScoringService();

        $poor = $scorer->evaluate([
            'exchange_rate_idr' => 16000,
            'local_price_min_idr' => 250000,
            'local_price_max_idr' => 300000,
            'global_price_min_usd' => 15,
            'global_price_max_usd' => 20,
            'estimated_logistics_idr' => 150000,
            'google_trends_score' => 25,
            'trend_direction' => 'declining',
            'keyword_competition' => 'high',
            'local_stock_status' => 'abundant',
            'shipping_resilience' => 'low',
        ]);

        $this->assertEquals('hold', $poor['recommendation']);
        $this->assertLessThan(40, $poor['viability_score']);
    }

    public function test_user_can_update_toggle_watchlist_and_delete_analysis(): void
    {
        $this->seed();
        $user = User::where('email', 'nadia@florametrics.test')->firstOrFail();
        $plant = PlantAnalysis::firstOrFail();
        $initialWatch = $plant->is_watchlisted;

        $this->actingAs($user)
            ->patch(route('analyses.watchlist', $plant))
            ->assertRedirect();
        $this->assertNotEquals($initialWatch, $plant->fresh()->is_watchlisted);

        $this->actingAs($user)
            ->get(route('analyses.edit', $plant))
            ->assertOk()
            ->assertSee($plant->common_name);

        $this->actingAs($user)
            ->put(route('analyses.update', $plant), [
                'researcher_name' => $user->name,
                'common_name' => 'Anthurium Updated Specimen',
                'scientific_name' => $plant->scientific_name,
                'category' => 'Anthurium',
                'origin_region' => 'Bogor',
                'research_date' => '2026-12-15',
                'care_difficulty' => 'sedang',
                'shipping_resilience' => 'high',
                'exchange_rate_idr' => 16000,
                'local_price_min_idr' => 300000,
                'local_price_max_idr' => 400000,
                'global_price_min_usd' => 90,
                'global_price_max_usd' => 130,
                'estimated_logistics_idr' => 150000,
                'primary_marketplace' => 'Etsy',
                'google_trends_score' => 82,
                'trend_direction' => 'surging',
                'monthly_search_volume' => 14000,
                'keyword_competition' => 'low',
                'local_stock_status' => 'scarce',
                'workflow_status' => 'approved',
                'summary_analysis' => 'Pembaruan data uji coba untuk verifikasi CRUD lengkap.',
            ])
            ->assertRedirect(route('analyses.show', $plant));

        $this->assertEquals('Anthurium Updated Specimen', $plant->fresh()->common_name);

        $this->actingAs($user)
            ->delete(route('analyses.destroy', $plant))
            ->assertRedirect(route('analyses.index'));

        $this->assertDatabaseMissing('plant_analyses', ['id' => $plant->id]);
    }
}
