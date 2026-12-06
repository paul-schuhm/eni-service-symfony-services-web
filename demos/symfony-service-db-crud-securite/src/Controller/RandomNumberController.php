<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\RandomGeneratorInterface;

final class RandomNumberController extends AbstractController
{
    #[Route('/random-numbers', name: 'random_numbers', methods: ['GET'])]
    public function randomNumbers(RandomGeneratorInterface $randomizer): JsonResponse
    {
        return $this->json(
            [
                'data' => $randomizer->next()
            ]
        );
    }
}
