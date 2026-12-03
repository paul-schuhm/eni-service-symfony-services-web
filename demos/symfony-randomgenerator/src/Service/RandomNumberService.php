<?php

namespace App\Service;

use App\Dto\RandomNumberQuery;
use App\Service\MessageGenerator;
use Exception;

/**
 * Prépare et génère des séquences de nombres aléatoires
 * Remarque : Un 'service' sans état (stateless)
 */
readonly class RandomNumberService
{
    public function __construct(
        public MessageGenerator $messageGenerator,
        public string $adminEmail
    ) {}

    /**
     * Retourne une séquence de 'quantity' nombre aléatoires de type int ou float,
     * entre min et max (exclus)
     * 
     * @throws Exception Si le type demandé n'est pas connu
     * @return array Une série de valeurs aléatoires
     */
    public function randomNumbers(\Random\Randomizer $randomizer, RandomNumberQuery $query, string $type): array
    {
        $result = [];

        var_dump($this->adminEmail);
        die;

        //Fonction de génération de nombres aléatoires
        $rand = NULL;

        switch ($type) {
            case 'int':
                $rand = function () use ($query, $randomizer) {
                    return $randomizer->getInt($query->min, $query->max);
                };
                break;
            case 'float':
                $rand = function () use ($query, $randomizer) {
                    return $randomizer->getFloat($query->min, $query->max);
                };
                break;
            default:
                throw new Exception("Unkown random number 'type' requested. Should not happen");
        }

        for ($i = 0; $i < $query->quantity; $i++) {
            $result[] = $rand();
        }

        return $result;
    }
}
