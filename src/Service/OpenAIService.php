<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class OpenAIService
{
    private const API_URL = 'https://api.openai.com/v1/chat/completions';
    private const MODEL = 'gpt-4o-mini'; // Bon rapport qualité/prix

    public function __construct(
        private HttpClientInterface $httpClient,
        private string $apiKey
    ) {}

    public function generatePost(
        string $businessName,
        string $sector,
        string $tone,
        string $platform,
        ?string $description = null
    ): array {
        $platformContext = match($platform) {
            'instagram' => 'Instagram (avec emojis, 2200 caractères max)',
            'facebook'  => 'Facebook (ton conversationnel, 500 caractères max)',
            'google'    => 'Google My Business (professionnel, 1500 caractères max)',
            default     => $platform
        };

        $toneContext = match($tone) {
            'pro'       => 'professionnel et sérieux',
            'sympa'     => 'sympathique et chaleureux',
            'dynamique' => 'dynamique et enthousiaste',
            default     => $tone
        };

        $descriptionLine = $description ? "- Description : {$description}" : "";

        $prompt = <<<PROMPT
Tu es un expert en marketing digital pour PME locales françaises.

Génère 3 variantes de posts pour {$platformContext} pour cette entreprise :
- Nom : {$businessName}
- Secteur : {$sector}
- Ton souhaité : {$toneContext}
{$descriptionLine}

Pour chaque variante, fournis :
...
PROMPT;

        $response = $this->httpClient->request('POST', self::API_URL, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type'  => 'application/json',
            ],
            'json' => [
                'model'    => self::MODEL,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'response_format' => ['type' => 'json_object'],
                'temperature' => 0.8,
            ]
        ]);

        $data = $response->toArray();
        return json_decode($data['choices'][0]['message']['content'], true);
    }
}
