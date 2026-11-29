<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainPage extends AbstractController
{
    #[Route('/MainPage', name: 'MainPage')]
    public function index(): Response
    {
        // na razie miasta na sztywno, później weźmiemy je z bazy
        $cities = [
            ['id' => 1, 'name' => 'Szczecin', 'lat' => 53.4285, 'lng' => 14.5528],
            ['id' => 2, 'name' => 'Warszawa', 'lat' => 52.2297, 'lng' => 21.0122],
            ['id' => 3, 'name' => 'Kraków', 'lat' => 50.0647, 'lng' => 19.9450],
        ];

        return $this->render('main_page/index.html.twig', [
            'cities' => $cities,
        ]);
    }
}
