<?php

namespace App\Controller;

use App\Entity\Forecast;
use App\Repository\ForecastRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class ApiController extends AbstractController
{
    #[Route('/test', name: 'api_test', methods: ['GET'])]
    public function test(): JsonResponse
    {
        return $this->json([
            'status' => 'ok',
            'user' => $this->getUser()->getUserIdentifier(),
        ]);
    }

    #[Route('/forecasts', name: 'api_forecasts', methods: ['GET'])]
    public function forecasts(
        ForecastRepository $forecastRepository
    ): JsonResponse
    {
        $forecasts = $forecastRepository->findAll();

        $data = [];

        foreach ($forecasts as $forecast) {
            $data[] = $this->forecastToArray($forecast);
        }

        return $this->json($data, 200);
    }

    #[Route('/forecast/{id}', name: 'api_forecast', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function forecast(
        int $id,
        ForecastRepository $forecastRepository
    ): JsonResponse
    {
        $forecast = $forecastRepository->find($id);

        if ($forecast === null) {
            return $this->json([
                'error' => 'Nie znaleziono prognozy',
            ], 404);
        }

        return $this->json(
            $this->forecastToArray($forecast),
            200
        );
    }

    private function forecastToArray(Forecast $forecast): array
    {
        return [
            'id' => $forecast->getId(),
            'city' => $forecast->getCity()?->getName(),
            'country' => $forecast->getCity()?->getCountry(),
            'date' => $forecast->getForecastDate()?->format('Y-m-d'),
            'temperature' => $forecast->getTemperature(),
            'windSpeed' => $forecast->getWindSpeed(),
            'precipitation' => $forecast->getPrecipitation(),
            'pollenLevel' => $forecast->getPollenLevel(),
        ];
    }
}
