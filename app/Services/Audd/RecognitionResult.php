<?php

namespace App\Services\Audd;

/**
 * Het verwerkte antwoord van Audd.io: welk nummer er herkend is, of dat er geen match is.
 */
final class RecognitionResult
{
    private function __construct(
        public readonly bool $matched,
        public readonly ?string $artist = null,
        public readonly ?string $title = null,
        public readonly ?string $album = null,
        public readonly ?string $releaseDate = null,
        public readonly ?string $label = null,
    ) {}

    public static function match(string $artist, string $title, ?string $album, ?string $releaseDate, ?string $label): self
    {
        return new self(true, $artist, $title, $album, $releaseDate, $label);
    }

    public static function noMatch(): self
    {
        return new self(false);
    }

    /**
     * Het releasejaar uit de datum (bijvoorbeeld "1982-11-30" wordt 1982).
     */
    public function releaseYear(): ?int
    {
        if ($this->releaseDate === null || ! preg_match('/^(\d{4})/', $this->releaseDate, $m)) {
            return null;
        }

        return (int) $m[1];
    }
}
