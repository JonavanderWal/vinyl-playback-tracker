<?php

namespace App\Services\Audd;

use RuntimeException;

/**
 * Audd.io gaf een foutmelding terug, bijvoorbeeld bij een ongeldige API-sleutel
 * of een bestand dat niet verwerkt kan worden.
 */
class AuddException extends RuntimeException
{
    public function __construct(string $message, public readonly ?int $errorCode = null)
    {
        parent::__construct($message);
    }
}
