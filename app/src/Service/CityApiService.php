<?php
// src/Service/CityApiService.php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class CityApiService
{
    private string $apiKey;

    public function __construct(
        private HttpClientInterface $client
    ) {
        $this->apiKey = '68cc4d4f91594635425606pabba99ac';
    }

    public function searchCity(string $query): array
    {
        $response = $this->client->request('GET', 'https://geocode.maps.co/search', [
            'query' => [
                'q' => $query,
                'api_key' => $this->apiKey,
            ],
        ]);

        if ($response->getStatusCode() !== 200) {
            return [];
        }

        return $response->toArray();
    }
}