<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/main', name: 'app_main', methods: ['GET'])] //Pongo dos rutas, siendo el raíz y el main en este caso
    #[Route('/', name: 'app_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('main/index.html.twig', [
            'hello_message' => 'Bienvenido a la Gestión de la Universidad',
        ]);
    }
}
