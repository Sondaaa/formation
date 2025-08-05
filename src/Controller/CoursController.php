<?php

namespace App\Controller;
use App\Entity\Cours;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CoursController extends AbstractController
{
    #[Route('/cours', name: 'app_cours')]
    public function index(): Response
    {
        // return $this->render('cours/index.html.twig', [
        //     'controller_name' => 'CoursController',
        // ]);
        // Récupérer tous les cours en base
        $cours = $this->getDoctrine()->getRepository(Cours::class)->findAll();

        // Renvoyer la vue avec les données
        return $this->render('cours/index.html.twig', [
            'cours' => $cours,
        ]);
    }
}
