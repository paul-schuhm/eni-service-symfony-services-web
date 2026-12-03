<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * DTO représentant les paramètres d'URL
 * pour la génération de nombres aléatoires
 */
class RandomNumberQuery
{

    //Constantes de classe
    /**Borne inférieure du générateur de nombre aléatoire */
    public const float MIN = 0;
    public const float MAX = 100;

    public function __construct(
        //Accéder à une constante de classe avec 'self'
        #[Assert\GreaterThan(-10_000, message: 'min must be gretaer than -10 000')]
        public float $min = self::MIN,

        #[Assert\LessThan(10_000, message: 'max must be greater than 10 000')]
        public float $max = self::MAX,

        #[Assert\LessThan(100)]
        #[Assert\GreaterThan(0)]
        public int $quantity = 1,
    ) {}

    #[Assert\IsTrue(message: "'min' must be lower than or equal to 'max'")]
    public function isRangeValid(): bool
    {
        return $this->min <= $this->max;
    }
}
