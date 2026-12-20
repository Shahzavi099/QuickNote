<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class NoteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_notes_created_today(): void
    {
        $noteToday = Note::create(['title' => 'Today Note', 'content' => 'Content']);
        
        // Create a note with yesterday's timestamp manually
        $noteYesterday = Note::create(['title' => 'Yesterday Note', 'content' => 'Content']);
        $noteYesterday->created_at = Carbon::yesterday();
        $noteYesterday->save();

        $response = $this->getJson('/api/notes/date/today');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['title' => 'Today Note'])
            ->assertJsonMissing(['title' => 'Yesterday Note']);
    }

    public function test_can_get_notes_created_yesterday(): void
    {
        $noteToday = Note::create(['title' => 'Today Note', 'content' => 'Content']);
        
        $noteYesterday = Note::create(['title' => 'Yesterday Note', 'content' => 'Content']);
        $noteYesterday->created_at = Carbon::yesterday();
        $noteYesterday->save();

        $response = $this->getJson('/api/notes/date/yesterday');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['title' => 'Yesterday Note'])
            ->assertJsonMissing(['title' => 'Today Note']);
    }

    public function test_can_get_notes_created_on_specific_date(): void
    {
        $targetDate = '2025-05-18';
        
        $noteTarget = Note::create(['title' => 'Specific Date Note', 'content' => 'Content']);
        $noteTarget->created_at = Carbon::parse($targetDate);
        $noteTarget->save();

        $noteOther = Note::create(['title' => 'Other Note', 'content' => 'Content']);
        $noteOther->created_at = Carbon::parse('2025-01-01');
        $noteOther->save();

        $response = $this->getJson("/api/notes/date/{$targetDate}");

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['title' => 'Specific Date Note'])
            ->assertJsonMissing(['title' => 'Other Note']);
    }

    public function test_can_get_notes_via_query_parameter(): void
    {
        $targetDate = '2025-05-18';
        
        $noteTarget = Note::create(['title' => 'Query Date Note', 'content' => 'Content']);
        $noteTarget->created_at = Carbon::parse($targetDate);
        $noteTarget->save();

        $response = $this->getJson("/api/notes?date={$targetDate}");

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['title' => 'Query Date Note']);
    }
}
