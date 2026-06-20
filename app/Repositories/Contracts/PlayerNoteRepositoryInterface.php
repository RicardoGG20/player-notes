<?php

namespace App\Repositories\Contracts;

use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Support\Collection;

interface PlayerNoteRepositoryInterface
{
    /**
     * @return Collection<int, PlayerNote>
     */
    public function getByPlayer(User $player): Collection;

    public function create(User $player, User $author, string $content): PlayerNote;
}
