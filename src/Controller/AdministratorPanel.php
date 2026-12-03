<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class AdministratorPanel
{
    #[Route('/AdministratorPanel', name: 'AdministratorPanel')]
    #[IsGranted("ROLE_ADMIN")]
    public function number(): Response
    {
        return new Response(
            '<html><body><p> hello it is administrator panel</body></html>'
        );
    }
}
