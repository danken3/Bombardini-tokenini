<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdministratorPanel
{
    #[Route('/AdministratorPanel', name: 'AdministratorPanel')]
    public function number(): Response
    {
        return new Response(
            '<html><body><p> hello it is administrator panel</body></html>'
        );
    }
}
