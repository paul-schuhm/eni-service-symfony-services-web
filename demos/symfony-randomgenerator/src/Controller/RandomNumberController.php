<?php

namespace App\Controller;

use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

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
        string $type = 'type',
        #[MapQueryParameter] ?int $min = 0,
        #[MapQueryParameter] ?int $max = 100,
    ): JsonResponse {

        $randomizer = new \Random\Randomizer();
        $randomNumber = NULL;

        /**
         * Problèmes possibles :
         * - Si c'est un float, il faut extraire de request->query une valeur de type float
         * - min <= max !
         * - min et max soient des valeurs entières ou flottantes (numbers)
         */

        //Récupère query parameter (ex: random-numbers?min=1)
        //sur l'objet Request
        // $min = $request->query->getInt('min');
        // $max = $request->query->getInt('max');

        switch ($type) {
            case 'int':
                $randomNumber = $randomizer->getInt($min, $max);
                break;
            case 'float':
                $randomNumber = $randomizer->getFloat($min, $max);
                break;
            default:
                throw new Exception("Unkown random number 'type' requested. Should not happen");
        }

        return $this->json(
            [
                'data' => $randomNumber,
            ]
        );
    }
}
