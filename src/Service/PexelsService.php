<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class PexelsService
{
    private const API_URL = 'https://api.pexels.com/v1/search';

    public function __construct(
        private HttpClientInterface $httpClient,
        private string $apiKey
    ) {}

    /**
     * Retourne jusqu'à $count URLs de photos pour un mot-clé donné.
     *
     * @return array<array{id: int, url: string, photographer: string, thumbnail: string}>
     */
    public function searchPhotos(string $query, int $count = 3): array
    {
        $response = $this->httpClient->request('GET', self::API_URL, [
            'headers' => [
                'Authorization' => $this->apiKey,
            ],
            'query' => [
                'query'    => $query,
                'per_page' => $count,
                'locale'   => 'fr-FR',
            ],
        ]);

        $data = $response->toArray();

        return array_map(fn(array $photo) => [
            'id'           => $photo['id'],
            'url'          => $photo['src']['large'],
            'thumbnail'    => $photo['src']['medium'],
            'photographer' => $photo['photographer'],
        ], $data['photos'] ?? []);
    }
}