<?php

namespace App\Service;

use Exception;

/**
 * Prépare et génère des séquences de nombres aléatoires
 * Remarque : Un 'service' sans état (stateless)
 */
readonly class RandomNumberService
{

    public function __construct(
        public \Random\Randomizer $randomizer,
        public string $type,
        public float $min,
        public float $max,
        public int $quantity
    ) {}

    /**
     * Retourne une séquence de 'quantity' nombre aléatoires de type int ou float,
     * entre min et max (exclus)
     * 
     * @throws Exception Si le type demandé n'est pas connu
     * @return array Une série de valeurs aléatoires
     */
    public function randomNumbers(): array
    {
        $result = [];

        //Fonction de génération de nombres aléatoires
        $rand = NULL;

        switch ($this->type) {
            case 'int':
                $rand = function () {
                    return $this->randomizer->getInt($this->min, $this->max);
                };
                break;
            case 'float':
                $rand = function () {
                    return $this->randomizer->getFloat($this->min, $this->max);
                };
                break;
            default:
                throw new Exception("Unkown random number 'type' requested. Should not happen");
        }

        for ($i = 0; $i < $this->quantity; $i++) {
            $result[] = $rand();
        }

        return $result;
    }
}
