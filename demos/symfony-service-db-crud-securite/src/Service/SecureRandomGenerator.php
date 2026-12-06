<?php

/**
 * Fournit un générateur de nombres aléatoires cryptographiquement sûr.
 *
 * À utiliser pour des valeurs devant rester IMPREVISIBLES : clés, vecteurs
 * d'initialisation, jetons de sécurité, sels, identifiants secrets.
 */

namespace App\Service;

use Override;

/**
 * Implémentation possible de l'interface RandomGeneratorInterface
 */
class SecureRandomGenerator implements RandomGeneratorInterface
{

    #[Override]
    public function next(): int|float
    {
        return 0;
    }
}
