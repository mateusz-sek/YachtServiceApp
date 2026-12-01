<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Client;
use App\Models\Ship;
use App\Models\Repair;
use Illuminate\Foundation\Testing\RefreshDatabase;

class YachtServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_repair_pdf_returns_404(): void
    {
        $response = $this->get('/repairs/99999/pdf');
        $response->assertStatus(404);
    }

    public function test_client_get_sum_calculates_only_unpaid_repairs(): void
    {
        $client = Client::create([
            'first_name' => 'Jan',
            'last_name' => 'Kowalski',
            'image' => 'default.jpg',
            'city' => 'Gdańsk',
            'street' => 'Morska',
            'number' => '10',
            'phone_number' => '500600700'
        ]);

        $ship = Ship::create([
            'clients_id' => $client->id,
            'image' => 'yacht.jpg',
            'name' => 'Bavaria 40'
        ]);

        Repair::create([
            'ship_id' => $ship->id,
            'price' => 1500,
            'date_of_payment' => '2026-12-10',
            'payemnt_done' => 0,
            'desc' => 'Serwis silnika'
        ]);

        Repair::create([
            'ship_id' => $ship->id,
            'price' => 2500,
            'date_of_payment' => '2026-12-15',
            'payemnt_done' => 0,
            'desc' => 'Malowanie dna'
        ]);

        Repair::create([
            'ship_id' => $ship->id,
            'price' => 9000,
            'date_of_payment' => '2026-11-01',
            'payemnt_done' => 1,
            'desc' => 'Wymiana żagli (opłacone)'
        ]);

        $result = $client->getSum();
        $this->assertEquals(4000, $result->sum);
    }

    public function test_api_unpaid_repairs_returns_valid_json_structure(): void
    {
        $response = $this->getJson('/api/repairs/unpaid');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'status',
                     'unpaid_count',
                     'total_debt_pln',
                     'data'
                 ]);
    }


    public function test_ai_estimate_uses_external_api_when_key_is_configured(): void
    {
        putenv('GEMINI_API_KEY=fake-test-key');

        \Illuminate\Support\Facades\Http::fake([
            '://googleapis.com*' => \Illuminate\Support\Facades\Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => '{"estimated_price": 3250, "breakdown": "Wymiana wirnika pompy oraz robocizna mechanika."}'
                        ]]
                    ]
                ]]
            ], 200),
        ]);

        $response = $this->postJson('/api/repairs/ai-estimate', [
            'desc' => 'Wymiana pompy wody w silniku jachtowym',
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'source' => 'gemini-ai',
                     'estimated_price' => 3250,
                 ]);

        putenv('GEMINI_API_KEY');
    }

    public function test_ai_estimate_validates_empty_description(): void
    {
        $this->postJson('/api/repairs/ai-estimate', ['desc' => ''])
             ->assertStatus(422);
    }

    public function test_parts_ai_page_renders_successfully(): void
    {
        $this->get('/parts')
             ->assertStatus(200)
             ->assertSee('Rozpoznawanie Części ze Zdjęcia');
    }

    public function test_parts_ai_requires_photo_or_part_name(): void
    {
        $this->post('/parts/estimate', [])
             ->assertSessionHasErrors(['part_name', 'part_photo']);
    }
}
