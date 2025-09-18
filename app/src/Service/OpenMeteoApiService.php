<?php
// src/Service/OpenMeteoApiService.php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class OpenMeteoApiService
{
    private string $apiKey;

    public function __construct(
        private HttpClientInterface $client
    ) {}

    public function getCurrentTemp(float $lat, float $long): array
    {
        $response = $this->client->request('GET', 'https://api.open-meteo.com/v1/forecast', [
            'query' => [
                'latitude' => $lat,
                'longitude' => $long,
                'current' => 'weather_code,apparent_temperature,is_day',
                'timeformat' => 'unixtime'
            ],
        ]);
        if ($response->getStatusCode() !== 200) {
            return [];
        }

        return $response->toArray();
    }
}