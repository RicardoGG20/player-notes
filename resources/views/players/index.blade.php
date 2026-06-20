<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Jugadores
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <ul class="divide-y divide-gray-200">
                    @forelse ($players as $player)
                        <li>
                            <a
                                href="{{ route('players.show', $player) }}"
                                class="block px-6 py-4 hover:bg-gray-50 transition"
                            >
                                <div class="font-medium text-gray-900">{{ $player->name }}</div>
                                <div class="text-sm text-gray-500">{{ $player->email }}</div>
                            </a>
                        </li>
                    @empty
                        <li class="px-6 py-4 text-sm text-gray-500">
                            No se encontraron jugadores.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
