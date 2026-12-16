<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FavoritosController extends AbstractController
{
    #[Route('/favoritos', name: 'favoritos')]
    public function index(): Response
    {
        return $this->render('favoritos/index.html.twig', [
            'controller_name' => 'FavoritosController',
        ]);
    }
}
