<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ApiPanel extends AbstractController
{
    #[Route(
        path: [
            'pl' => '/ApiPanel',
            'en' => '/en/ApiPanel'
        ],
        name: 'ApiPanel'
    )]
    #[IsGranted("ROLE_API_USER")]
    public function index(): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('api/index.html.twig', [
            'hasKey' => $user->getApiKeyHash() !== null,
        ]);
    }

    #[Route(
        path: [
            'pl' => '/ApiPanel/generate',
            'en' => '/en/ApiPanel/generate'
        ],
        name: 'ApiPanel_generate',
        methods: ['POST']
    )]
    #[IsGranted("ROLE_API_USER")]
    public function generate(Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('generate_api_key', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        /** @var User $user */
        $user = $this->getUser();

        $apiKey = bin2hex(random_bytes(32));

        $user->setApiKeyHash(hash('sha256', $apiKey));
        $entityManager->flush();

        $this->addFlash('api_key', $apiKey);

        return $this->redirectToRoute('ApiPanel', [
            '_locale' => $request->getLocale(),
        ]);
    }
}
