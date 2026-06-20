<div>
    <x-action-section>
        <x-slot name="title">
            Historial de notas
        </x-slot>

        <x-slot name="description">
            Notas internas sobre {{ $player->name }}.
        </x-slot>

        <x-slot name="content">
            @can('create-player-note')
                <form wire:submit="saveNote" class="mb-6">
                    <div>
                        <x-label for="content" value="Agregar nota (máx. {{ $maxContentLength }} caracteres)" />
                        <textarea
                            id="content"
                            wire:model.live="content"
                            maxlength="{{ $maxContentLength }}"
                            rows="4"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            placeholder="Escribe una nota interna..."
                        ></textarea>
                        <div class="mt-1 flex items-center justify-end">
                            <span @class([
                                'text-xs',
                                'text-gray-500' => $contentLength < ($maxContentLength * 0.9),
                                'text-amber-600' => $contentLength >= ($maxContentLength * 0.9) && $contentLength <= $maxContentLength,
                                'text-red-600' => $contentLength > $maxContentLength,
                            ])>
                                {{ $contentLength }} / {{ $maxContentLength }} caracteres
                            </span>
                        </div>
                        <x-input-error for="content" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-button wire:loading.attr="disabled">
                            Guardar nota
                        </x-button>
                    </div>
                </form>
            @endcan

            @if ($notes->isEmpty())
                <p class="text-sm text-gray-500">Aún no hay notas.</p>
            @else
                <div class="w-full">
                    <table class="w-full table-fixed divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="w-36 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fecha
                                </th>
                                <th class="w-40 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Autor
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nota
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($notes as $note)
                                <tr wire:key="note-{{ $note->id }}">
                                    <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
                                        {{ $note->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
                                        {{ $note->author->name }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        @php
                                            $isTruncated = mb_strlen($note->content) > $notePreviewLength;
                                        @endphp

                                        <span class="break-words">
                                            {{ $isTruncated ? Str::limit($note->content, $notePreviewLength) : $note->content }}
                                        </span>

                                        @if ($isTruncated)
                                            <button
                                                type="button"
                                                wire:click="showFullNote({{ $note->id }})"
                                                class="ms-1 text-sm font-medium text-indigo-600 hover:text-indigo-800 underline"
                                            >
                                                Ver más
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-slot>
    </x-action-section>

    <x-dialog-modal wire:model.live="showNoteModal">
        <x-slot name="title">
            @if ($viewingNote)
                Nota del {{ $viewingNote->created_at->format('d/m/Y H:i') }}
            @endif
        </x-slot>

        <x-slot name="content">
            @if ($viewingNote)
                <p class="text-sm text-gray-500">
                    Autor: <span class="font-medium text-gray-700">{{ $viewingNote->author->name }}</span>
                </p>

                <div class="mt-4 max-h-96 overflow-y-auto rounded-md border border-gray-200 bg-gray-50 p-4">
                    <p class="whitespace-pre-wrap break-words text-sm text-gray-700">
                        {{ $viewingNote->content }}
                    </p>
                </div>
            @endif
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="closeNoteModal" wire:loading.attr="disabled">
                Cerrar
            </x-secondary-button>
        </x-slot>
    </x-dialog-modal>
</div>
