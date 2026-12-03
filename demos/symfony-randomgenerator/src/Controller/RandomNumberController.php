<?php

namespace App\Controller;


use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use App\Dto\RandomNumberQuery;
use App\Service\RandomNumberService;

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
        RandomNumberQuery $query,
        //On a déplacé toute notre logique métier dans un service
        //Le controleur l'instancie et l'utilise pour construire la réponse (orchestre)
        RandomNumberService $randomNumberService,
        string $type = 'int',
    ): JsonResponse {

        return $this->json(
            [
                'data' => $randomNumberService->randomNumbers(),
            ]
        );
    }
}
