<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\GameRepository;


#[Route('/api')]
final class GameController extends AbstractController
{
    #[Route('/games', name: 'get_games')]
    public function getGames(GameRepository $gameRepository): Response
    {
     $games = $gameRepository->findAll();

        return $this->json(  $games );
    }
}
