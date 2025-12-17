<?php

namespace App\Controller;

use App\Entity\Movie;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class RentalController extends AbstractController
{
    #[Route('/location/{id}', name: 'app_rental_new')]
    #[IsGranted('ROLE_USER')] // Bloque si pas connecté (renvoie vers login)
    public function rent(Movie $movie): Response
    {

        $this->addFlash('success', 'Félicitations ! Vous avez loué le film : ' . $movie->getTitle());

        // 3. On redirige vers la liste des films
        return $this->redirectToRoute('app_movie_index');
    }
}