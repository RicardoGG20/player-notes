<?php

namespace App\Repositories\Eloquent;

use App\Models\PlayerNote;
use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Support\Collection;

class PlayerNoteRepository implements PlayerNoteRepositoryInterface
{
    /**
     * @return Collection<int, PlayerNote>
     */
    public function getByPlayer(User $player): Collection
    {
        return PlayerNote::query()
            ->where('user_id', $player->id)
            ->with('author')
            ->orderByDesc('created_at')
            ->get();
    }

    public function create(User $player, User $author, string $content): PlayerNote
    {
        return PlayerNote::query()->create([
            'user_id' => $player->id,
            'author_id' => $author->id,
            'content' => $content,
        ]);
    }
}
