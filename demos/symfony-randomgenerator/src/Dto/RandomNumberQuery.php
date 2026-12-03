<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

// Install: composer require symfony/serializer-pack et composer require symfony/validator

final class RandomNumberQuery
{

    public const float MIN = 0;
    public const float MAX = 100;

    public function __construct(
        #[Assert\Choice(choices: ['int', 'float'])]
        public string $type = 'int',

        #[Assert\Finite]
        public float $min = self::MIN,

        #[Assert\Finite]
        public float $max = self::MAX,
    ) {}

    #[Assert\IsTrue(message: '"min" doit être inférieur ou égal à "max".')]
    public function isRangeValid(): bool
    {
        return $this->min <= $this->max;
    }

    #[Assert\IsTrue(message: 'Aucun entier dans l\'intervalle demandé.')]
    public function isIntRangeValid(): bool
    {
        if ($this->type !== 'int' || $this->min > $this->max) {
            return true; // cas traité par une autre contrainte
        }
        return ceil($this->min) <= floor($this->max);
    }
}
