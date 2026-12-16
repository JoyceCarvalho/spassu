<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProcessosController extends AbstractController
{
    #[Route('/', name: 'processos')]
    public function index(): Response
    {
        return $this->render('processos/index.html.twig', [
            'controller_name' => 'ProcessosController',
        ]);
    }
}
