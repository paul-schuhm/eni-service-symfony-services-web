<?php
//Présentation readonly, static (méthodes/variables)

//Objects immuables (immutable)
class Person
{
    //Variable statique = variable de classe (pas liée à une instance/objet)
    static int $instances = 0;
    //Méthode statique = méthode de classe
    //Executer une méthode SANS instance de la classe
    //équivalent à une fonction dans l'espace de nom de la classe
    static public function nbofInstances()
    {
        echo "Il y a " . static::$instances . " instance(s) de la classe " . self::class . PHP_EOL;
    }
    public function __construct(
        readonly public string $name,
    ) {
        //Accéder à la propriété static depuis la classe
        //Incrémenter le nb d'instances
        static::$instances++;
    }
}

$p = new Person("doe");
$p = new Person("doe");
//Appeler une méthode statique
Person::nbofInstances();
