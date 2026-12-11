<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Resultaat van de herkenning</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-500">Herkend nummer</p>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $recognition['title'] }} – {{ $recognition['artist'] }}</p>
                <p class="text-sm text-gray-600">
                    Album: {{ $recognition['album'] ?? 'onbekend' }}@if ($recognition['year']), {{ $recognition['year'] }}@endif
                </p>
            </div>

            @if ($recognition['outcome'] === 'opgeslagen')
                <div class="rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                    <p class="font-semibold">Herkend en opgeslagen</p>
                    <p class="mt-1">
                        Het luistermoment is opgeslagen bij je plaat "{{ $recognition['record_title'] }}"
                        op {{ $listenedAt->format('d-m-Y') }} om {{ $listenedAt->format('H:i') }}.
                    </p>
                </div>
            @elseif ($records->isNotEmpty())
                <form method="POST" action="{{ route('recognitions.choose') }}"
                      class="rounded-md bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                    @csrf
                    <fieldset>
                        <legend class="font-semibold">Bij welke plaat hoort dit nummer?</legend>
                        <p class="mt-1">Er passen meerdere platen uit je collectie. Kies de plaat die je nu draait.</p>
                        <div class="mt-3 space-y-2">
                            @foreach ($records as $record)
                                <label class="flex items-center gap-3 bg-white border border-amber-200 rounded-md px-3 py-2">
                                    <input type="radio" name="record_id" value="{{ $record->id }}" required class="text-gray-800 focus:ring-gray-500">
                                    <span>{{ $record->title }} – {{ $record->artist }}@if ($record->release_year) ({{ $record->release_year }})@endif</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <x-input-error :messages="$errors->get('record_id')" class="mt-2" />
                    <x-primary-button class="mt-4">Luistermoment opslaan</x-primary-button>
                </form>
            @else
                <div class="rounded-md bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                    <p class="font-semibold">Deze plaat staat nog niet in je collectie</p>
                    <p class="mt-1">
                        Er is geen luistermoment opgeslagen. Voeg de plaat eerst toe aan je collectie
                        en upload het fragment daarna opnieuw.
                    </p>
                    <a href="{{ route('records.create') }}" class="mt-3 inline-block font-semibold underline">Plaat toevoegen</a>
                </div>
            @endif

            <div class="flex gap-6 text-sm">
                <a href="{{ route('recognitions.create') }}" class="text-indigo-600 hover:underline">Nog een fragment uploaden</a>
                <a href="{{ route('records.index') }}" class="text-indigo-600 hover:underline">Naar Mijn collectie</a>
            </div>
        </div>
    </div>
</x-app-layout>
