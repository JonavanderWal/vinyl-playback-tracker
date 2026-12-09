@csrf

<div>
    <x-input-label for="title" value="Titel *" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $record->title)" required maxlength="255" />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div>
    <x-input-label for="artist" value="Artiest *" />
    <x-text-input id="artist" name="artist" type="text" class="mt-1 block w-full" :value="old('artist', $record->artist)" required maxlength="255" />
    <x-input-error :messages="$errors->get('artist')" class="mt-2" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
        <x-input-label for="release_year" value="Releasejaar" />
        <x-text-input id="release_year" name="release_year" type="number" min="1900" max="{{ now()->year }}" class="mt-1 block w-full" :value="old('release_year', $record->release_year)" />
        <x-input-error :messages="$errors->get('release_year')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="genre" value="Genre" />
        <x-text-input id="genre" name="genre" type="text" class="mt-1 block w-full" :value="old('genre', $record->genre)" maxlength="100" />
        <x-input-error :messages="$errors->get('genre')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="condition" value="Conditie" />
        <select id="condition" name="condition" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">– Kies –</option>
            @foreach (\App\Models\Record::CONDITIONS as $waarde => $label)
                <option value="{{ $waarde }}" @selected(old('condition', $record->condition) === $waarde)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('condition')" class="mt-2" />
    </div>
</div>

<p class="text-sm text-gray-500">Velden met * zijn verplicht.</p>

<div class="flex items-center gap-3">
    <x-primary-button>Opslaan</x-primary-button>
    <a href="{{ route('records.index') }}" class="text-sm text-gray-600 hover:underline">Annuleren</a>
</div>
