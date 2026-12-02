<?php

/**
 * Point d'entée de l'application
 */

// Le seul require du projet !
// Charge l'autoloader PSR-4 généré par Composer !
require_once 'vendor/autoload.php';

use ACDL\App\Model\Address;
use ACDL\App\Model\User;

$user = new User(new Address(), "john");
dump($user);
