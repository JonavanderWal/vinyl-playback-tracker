<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Controle van het geüploade geluidsfragment, voordat er iets naar Audd.io gaat:
 * alleen mp3, wav of m4a (op extensie én inhoud) en maximaal 10 MB.
 */
class UploadFragmentRequest extends FormRequest
{
    public const MAX_KB = 10240;

    public const MIME_TYPES = [
        'audio/mpeg', 'audio/mp3',
        'audio/wav', 'audio/x-wav', 'audio/wave', 'audio/vnd.wave',
        'audio/mp4', 'audio/x-m4a', 'audio/m4a', 'audio/aac', 'video/mp4',
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fragment' => [
                'required',
                'file',
                'max:'.self::MAX_KB,
                'extensions:mp3,wav,m4a',
                'mimetypes:'.implode(',', self::MIME_TYPES),
            ],
        ];
    }

    public function messages(): array
    {
        $ongeldig = 'Dit bestand kan niet worden gebruikt. Kies een mp3, wav of m4a van maximaal 10 MB.';

        return [
            'fragment.required' => 'Kies een fragment om te laten herkennen.',
            'fragment.file' => $ongeldig,
            'fragment.uploaded' => 'Het uploaden is mislukt. Het bestand is waarschijnlijk te groot voor de server.',
            'fragment.max' => 'Het bestand is te groot. Het mag maximaal 10 MB zijn.',
            'fragment.extensions' => $ongeldig,
            'fragment.mimetypes' => $ongeldig,
        ];
    }
}
