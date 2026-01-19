<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/', name: 'app_main_cntroller')]
    public function index(): Response
    {
        return $this->render('main_cntroller/index.html.twig', [
            'saludo' => ("Bienvenido a la Gestión de la Universidad"),
        ]);
    }
}
