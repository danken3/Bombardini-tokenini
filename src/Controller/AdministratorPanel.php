<?php

namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class AdministratorPanel extends AbstractController
{
    #[Route(
        path: [
            'pl' => '/AdministratorPanel',
            'en' => '/en/AdministratorPanel'
        ],
        name: 'AdministratorPanel'
    )]
    #[IsGranted("ROLE_ADMIN")]
    public function number(): Response
    {
        return $this->render('admin/index.html.twig');
    }
}
