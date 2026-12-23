<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Note;

class StatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_stats_returns_total_notes()
    {
        Note::factory()->count(3)->create();

        $response = $this->get('/api/stats');

        $response->assertStatus(200);
        $response->assertJson(['total' => 3]);
    }
}
