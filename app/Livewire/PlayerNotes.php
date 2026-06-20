<?php

namespace App\Livewire;

use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class PlayerNotes extends Component
{
    use AuthorizesRequests;

    public User $player;

    public string $content = '';

    private PlayerNoteRepositoryInterface $playerNoteRepository;

    public function boot(PlayerNoteRepositoryInterface $playerNoteRepository): void
    {
        $this->playerNoteRepository = $playerNoteRepository;
    }

    /**
     * @return array<string, list<string>>
     */
    protected function rules(): array
    {
        return [
            'content' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'content.required' => 'La nota es obligatoria.',
            'content.max' => 'La nota no puede superar los 1000 caracteres.',
        ];
    }

    public function saveNote(): void
    {
        $this->authorize('create-player-note');

        $validated = $this->validate();

        $this->playerNoteRepository->create(
            $this->player,
            Auth::user(),
            $validated['content'],
        );

        $this->reset('content');
    }

    public function render(): View
    {
        return view('livewire.player-notes', [
            'notes' => $this->playerNoteRepository->getByPlayer($this->player),
        ]);
    }
}
