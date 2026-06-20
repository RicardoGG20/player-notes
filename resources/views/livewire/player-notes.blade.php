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
                        <x-label for="content" value="Agregar nota" />
                        <textarea
                            id="content"
                            wire:model="content"
                            rows="4"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            placeholder="Escribe una nota interna..."
                        ></textarea>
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
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fecha
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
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
                                        {{ $note->content }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-slot>
    </x-action-section>
</div>
