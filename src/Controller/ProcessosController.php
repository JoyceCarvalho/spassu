<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ProcessosController extends AbstractController
{
    #[Route('/', name: 'processos')]
    public function index(Request $request): Response
    {
        $estado = '/';
        if ($request->query->has('estado')) {
            $estado = $request->query->get('estado');
        }

        return $this->render('processos/index.html.twig', [
            'controller_name' => 'ProcessosController',
            'estado' => $estado,
        ]);
    }
}
