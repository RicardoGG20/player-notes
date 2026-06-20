<?php

namespace Tests\Feature;

use App\Livewire\PlayerNotes;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlayerNoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_note_is_persisted_in_database(): void
    {
        $author = User::factory()->supportAgent()->create();
        $player = User::factory()->create();

        $this->actingAs($author);

        Livewire::test(PlayerNotes::class, ['player' => $player])
            ->set('content', 'Internal support note.')
            ->call('saveNote')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('player_notes', [
            'user_id' => $player->id,
            'author_id' => $author->id,
            'content' => 'Internal support note.',
        ]);
    }
}
