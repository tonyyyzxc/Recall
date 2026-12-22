<?php

namespace App\Exceptions;

use RuntimeException;

class GroqException extends RuntimeException
{
    public function __construct(string $message, public readonly bool $missingKey = false)
    {
        parent::__construct($message);
    }

    public static function missingKey(): self
    {
        return new self('Add GROQ_API_KEY to enable Ask Recall.', true);
    }
}
