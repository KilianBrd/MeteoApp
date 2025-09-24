<?php

namespace App\Controller;

use App\Service\CityApiService;
use App\Service\OpenMeteoApiService;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    // src/Controller/SearchController.php
    #[Route('/search', name: 'search_city', methods: ['GET', 'POST'])]
    public function search(Request $request, CityApiService $cityApiService, OpenMeteoApiService $openMeteoApiService): Response
    {
        $query = $request->query->get('q');
        $results = $query
            ? (!empty($cityApiService->searchCity($query)) ? $cityApiService->searchCity($query)[0] : [])
            : [];

        $informationFinal = [];
        if (!empty($results)) {
            $informationFinal = $results["display_name"] ? $openMeteoApiService->getCurrentTemp($results["lat"], $results["lon"]) : null;
        }
        

        // Si on a des données météo, on les traite pour la vue
        $weatherData = null;
        $cityInfo = null;

        
        if ($informationFinal) {
            $weatherData = $this->processCurrentWeatherData($informationFinal);
            $cityInfo = [
                'display_name' => $results["display_name"],
                'latitude' => $results["lat"],
                'longitude' => $results["lon"]
            ];
        }


        return $this->render('weather/search.html.twig', [
            'weather_data' => $weatherData,
            'city_info' => $cityInfo,
            'search_query' => $query,
            'has_results' => !empty($informationFinal),
            'query' => $query
        ]);
    }

    private function processCurrentWeatherData(array $rawData): array
    {
        // Conversion du timestamp Unix en objet DateTime
        $currentTime = new DateTime();
        $currentTime->setTimestamp($rawData['current']['time']);

        // Ajustement du fuseau horaire si nécessaire
        if (isset($rawData['utc_offset_seconds'])) {
            $timezone = new \DateTimeZone(sprintf('%+03d:00', $rawData['utc_offset_seconds'] / 3600));
            $currentTime->setTimezone($timezone);
        }

        // Interprétation du code météo WMO
        $weatherDescription = $this->getWeatherDescription($rawData['current']['weather_code']);

        return [
            'latitude' => $rawData['latitude'],
            'longitude' => $rawData['longitude'],
            'generationtime_ms' => $rawData['generationtime_ms'],
            'utc_offset_seconds' => $rawData['utc_offset_seconds'],
            'timezone' => $rawData['timezone'],
            'timezone_abbreviation' => $rawData['timezone_abbreviation'],
            'elevation' => $rawData['elevation'],
            'current_units' => $rawData['current_units'],
            'current' => [
                'time' => $currentTime,
                'interval' => $rawData['current']['interval'],
                'weather_code' => $rawData['current']['weather_code'],
                'apparent_temperature' => $rawData['current']['apparent_temperature'],
                'is_day' => $rawData['current']['is_day']
            ],
            'current_temperature' => $rawData['current']['apparent_temperature'],
            'weather_description' => $weatherDescription,
            'day_night_status' => $rawData['current']['is_day'] ? 'Jour' : 'Nuit',
            'last_update' => $currentTime,
            'generation_time' => $rawData['generationtime_ms'],
            'is_day' => (bool) $rawData['current']['is_day']
        ];
    }

    private function getWeatherDescription(int $weatherCode): string
    {
        $weatherCodes = [
            0 => 'Ciel dégagé',
            1 => 'Principalement dégagé',
            2 => 'Partiellement nuageux', 
            3 => 'Couvert',
            45 => 'Brouillard',
            48 => 'Brouillard givrant',
            51 => 'Bruine légère',
            53 => 'Bruine modérée',
            55 => 'Bruine dense',
            56 => 'Bruine verglaçante légère',
            57 => 'Bruine verglaçante dense',
            61 => 'Pluie faible',
            63 => 'Pluie modérée',
            65 => 'Pluie forte',
            66 => 'Pluie verglaçante légère',
            67 => 'Pluie verglaçante forte',
            71 => 'Chute de neige faible',
            73 => 'Chute de neige modérée',
            75 => 'Chute de neige forte',
            77 => 'Grains de neige',
            80 => 'Averses faibles',
            81 => 'Averses modérées',
            82 => 'Averses violentes',
            85 => 'Averses de neige faibles',
            86 => 'Averses de neige fortes',
            95 => 'Orage faible ou modéré',
            96 => 'Orage avec grêle légère',
            99 => 'Orage avec grêle forte'
        ];

        return $weatherCodes[$weatherCode] ?? 'Condition météo inconnue';
    }

}