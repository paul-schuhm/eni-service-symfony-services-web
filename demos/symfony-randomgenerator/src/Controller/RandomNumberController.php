<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use App\Dto\RandomNumberQuery;
use Symfony\Component\Routing\Requirement\Requirement;

class RandomNumberController extends AbstractController
{

    //1 méthode = 1 controleur
    //1 controleur associe METHODE HTTP + URL => code a executer
    //Ex: GET /random-numbers=> methode randomNumbers()
    // /random-numbers/int et random-numbers/float
    // /random-numbers
    // /random-numbers?min=1

    #[Route(
        path: '/random-numbers/{type}',
        name: 'random_numbers',
        methods: ['GET'],
        requirements: ['type' => 'int|float'],
    )]
    public function randomNumbers(
        #[MapQueryString(validationFailedStatusCode: Response::HTTP_UNPROCESSABLE_ENTITY)]
        RandomNumberQuery $query = new RandomNumberQuery(),
        string $type = 'int'
    ): JsonResponse {

        $randomizer = new \Random\Randomizer();

        $randomNumber = $type === 'int'
            ? $randomizer->getInt((int) ceil($query->min), (int) floor($query->max))
            : $randomizer->getFloat($query->min, $query->max, \Random\IntervalBoundary::ClosedClosed);

        return $this->json(['type' => $query->type, 'number' => $randomNumber]);
    }
}
