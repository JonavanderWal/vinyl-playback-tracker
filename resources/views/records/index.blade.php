<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mijn collectie</h2>
            <a href="{{ route('records.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Plaat toevoegen
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <form method="GET" action="{{ route('records.index') }}" class="flex gap-2">
                <x-text-input name="q" type="search" value="{{ $zoek }}" placeholder="Zoek op titel of artiest…" class="w-full sm:w-80" />
                <x-secondary-button type="submit">Zoeken</x-secondary-button>
            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if ($records->isEmpty())
                    <div class="p-6 text-gray-600">
                        @if ($zoek !== '')
                            Geen platen gevonden voor "{{ $zoek }}".
                        @else
                            Je collectie is nog leeg. Voeg je eerste plaat toe.
                        @endif
                    </div>
                @else
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-700">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Titel</th>
                                <th class="px-4 py-3 font-semibold">Artiest</th>
                                <th class="px-4 py-3 font-semibold">Jaar</th>
                                <th class="px-4 py-3 font-semibold">Genre</th>
                                <th class="px-4 py-3 font-semibold">Conditie</th>
                                <th class="px-4 py-3 font-semibold text-right">Acties</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($records as $record)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $record->title }}</td>
                                    <td class="px-4 py-3">{{ $record->artist }}</td>
                                    <td class="px-4 py-3">{{ $record->release_year ?? '–' }}</td>
                                    <td class="px-4 py-3">{{ $record->genre ?? '–' }}</td>
                                    <td class="px-4 py-3">{{ $record->conditionLabel() ?? '–' }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('records.edit', $record) }}" class="text-indigo-600 hover:underline">Bewerken</a>
                                        <form method="POST" action="{{ route('records.destroy', $record) }}" class="inline ms-3"
                                              onsubmit="return confirm('Weet je zeker dat je &quot;{{ addslashes($record->title) }}&quot; wilt verwijderen? De luistermomenten van deze plaat worden ook verwijderd.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Verwijderen</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <p class="text-sm text-gray-500">{{ $records->count() }} {{ $records->count() === 1 ? 'plaat' : 'platen' }}</p>
        </div>
    </div>
</x-app-layout>
