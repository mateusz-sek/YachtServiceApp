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
}
