<?php

namespace App\Controller;

use App\Repository\CityRepository;
use App\Repository\ForecastRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class MainPage extends AbstractController
{
    #[Route(
        path: [
            'pl' => '/',
            'en' => '/en'
        ],
        name: 'MainPage'
    )]
    public function index(
        CityRepository $cityRepository,
        ForecastRepository $forecastRepository
    ): Response
    {
        $cities = [];

        foreach ($cityRepository->findAll() as $city) {
//            $today = new \DateTime(
//                'today',
//                new \DateTimeZone($city->getTimezone())
//            );

            $forecast = $forecastRepository->findOneBy([
                'city' => $city,
                //'forecastDate' => $today,
            ], ['id' => 'DESC']);

            $cities[] = [
                'id' => $city->getId(),
                'name' => $city->getName(),
                'country' => $city->getCountry(),
                'lat' => $city->getLatitude(),
                'lng' => $city->getLongitude(),
                'timezone' => $city->getTimezone(),
                'forecast' => $forecast ? [
                    'date' => $forecast->getForecastDate()->format('d.m.Y'),
                    'temperature' => $forecast->getTemperature(),
                    'windSpeed' => $forecast->getWindSpeed(),
                    'precipitation' => $forecast->getPrecipitation(),
                    'pollenLevel' => $forecast->getPollenLevel(),
                ] : null,
            ];
        }

        return $this->render('main_page/index.html.twig', [
            'cities' => $cities,
        ]);
    }
}
