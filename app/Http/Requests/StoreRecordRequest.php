<?php

namespace App\Http\Requests;

use App\Models\Record;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Controle van het formulier "Plaat toevoegen".
 */
class StoreRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'release_year' => ['nullable', 'integer', 'min:1900', 'max:'.now()->year],
            'genre' => ['nullable', 'string', 'max:100'],
            'condition' => ['nullable', Rule::in(array_keys(Record::CONDITIONS))],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Titel is verplicht.',
            'title.max' => 'De titel mag maximaal 255 tekens zijn.',
            'artist.required' => 'Artiest is verplicht.',
            'artist.max' => 'De artiest mag maximaal 255 tekens zijn.',
            'release_year.integer' => 'Vul een jaartal in, bijvoorbeeld 1982.',
            'release_year.min' => 'Het releasejaar moet 1900 of later zijn.',
            'release_year.max' => 'Het releasejaar mag niet in de toekomst liggen.',
            'genre.max' => 'Het genre mag maximaal 100 tekens zijn.',
            'condition.in' => 'Kies een conditie uit de lijst.',
        ];
    }
}
