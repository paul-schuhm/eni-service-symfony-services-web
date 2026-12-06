<?php

/**
 * Interface d'un générateur de nombre aléatoires
 * utilisé par notre service web
 */

namespace App\Service;

/**
 * Inversion de dépendances : les autres services dépendent de cette interface (injection)
 * PAS d'une implémentation en particulier. On peut donc changer d'implémentation SANS
 * impacter notre service web. Utiliser un générateur simple, cryptographiquement sûr, etc.
 * @see la configuration dans config/services.yaml
 */
interface RandomGeneratorInterface
{
    /**
     * Retourne le prochain nombre aléatoire
     *
     * @return int|float
     */
    public function next(): int|float;
}
