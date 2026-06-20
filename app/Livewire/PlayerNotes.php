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

    public const MAX_CONTENT_LENGTH = 1000;

    public const NOTE_PREVIEW_LENGTH = 100;

    public User $player;

    public string $content = '';

    public bool $showNoteModal = false;

    public ?int $viewingNoteId = null;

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
            'content' => ['required', 'string', 'max:'.self::MAX_CONTENT_LENGTH],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'content.required' => 'La nota es obligatoria.',
            'content.max' => 'La nota no puede superar los '.self::MAX_CONTENT_LENGTH.' caracteres.',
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

    public function showFullNote(int $noteId): void
    {
        $this->viewingNoteId = $noteId;
        $this->showNoteModal = true;
    }

    public function closeNoteModal(): void
    {
        $this->showNoteModal = false;
        $this->viewingNoteId = null;
    }

    public function render(): View
    {
        $notes = $this->playerNoteRepository->getByPlayer($this->player);

        return view('livewire.player-notes', [
            'notes' => $notes,
            'viewingNote' => $this->viewingNoteId
                ? $notes->firstWhere('id', $this->viewingNoteId)
                : null,
            'maxContentLength' => self::MAX_CONTENT_LENGTH,
            'notePreviewLength' => self::NOTE_PREVIEW_LENGTH,
            'contentLength' => mb_strlen($this->content),
        ]);
    }
}
