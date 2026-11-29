<?php

namespace App\Controller;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainPage
{
    #[Route('/MainPage', name: 'MainPage')]
    public function number(): Response
    {
        return new Response(
            '<html><body><p> hello it is Main page</body></html>'
        );
    }
}
