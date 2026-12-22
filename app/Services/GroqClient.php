<?php

namespace App\Services;

use App\Exceptions\GroqException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class GroqClient
{
    public function isConfigured(): bool
    {
        return filled(config('services.groq.key'));
    }

    public function chat(array $messages, array $options = []): string
    {
        if (! $this->isConfigured()) {
            throw GroqException::missingKey();
        }

        $payload = array_merge([
            'model' => config('services.groq.model'),
            'messages' => $messages,
            'temperature' => 0.2,
        ], $options);

        try {
            $response = Http::withToken((string) config('services.groq.key'))
                ->acceptJson()
                ->timeout((int) config('services.groq.timeout', 45))
                ->post(rtrim((string) config('services.groq.base_url'), '/').'/chat/completions', $payload);
        } catch (ConnectionException) {
            throw new GroqException('Could not reach the AI service. Please try again.');
        }

        if ($response->status() === 429) {
            throw new GroqException('The AI rate limit was reached. Please wait a moment and try again.');
        }

        if (! $response->successful()) {
            throw new GroqException('The AI service returned an error. Please try again.');
        }

        $content = data_get($response->json(), 'choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            throw new GroqException('The AI service returned an empty response. Please try again.');
        }

        return $content;
    }
}
