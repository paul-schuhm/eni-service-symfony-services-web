<?php

//Classe
class Person
{
    //État interne de l'objet (masqué, privé)
    //Syntaxe promotion du constructeur (PHP 8)
    //Constructeur : fonction appelée à l'instanciation de l'objet (new)
    public function __construct(
        protected string $firstName,
        private string $lastName,
        private ?DateTimeImmutable $birthDate = NULL // ?DateTimeImmutable <=> DateTimeImmutable | NULL
    ) {
        //Tester si valeurs fournies sont correctes. Si c'est pas le
        //cas, on pourrait annuler l'instanciation de l'objet.
        //Initialiser l'objet dans un état valide.
    }

    //Méthode : fonction de l'objet avec une visibilité (public, private, protected)
    public function age(): string|null
    {
        if (!isset($this->birthDate))
            return NULL;
        $now = new DateTimeImmutable();
        //Différence de date
        $diff = $now->diff($this->birthDate);
        return $diff->y;
    }
    /**
     * Retourne une représentation de l'objet sous forme de chaine de caractères
     */
    public function __toString(): string
    {
        return "Prénom : {$this->firstName} Nom : {$this->lastName}\nDate de naissance: {$this->birthDate->format('Y')}";
    }

    //Sérialization: convertir un objet en chaine de caractère dans un certain format (json)
    //Donnée sérializée : représentation faite pour le transport ou le stockage
    public function __serialize(): array
    {
        //Normalisation: convertir un objet en tableau PHP (clé/valeur)
        return [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
        ];
    }

    // public function __unserialize(array $data): void
    // {
    //     $this->firstName = $data['first_name'];
    // }
}

$john = new Person("John", "Doe", new DateTimeImmutable("1990-06-20"));
//Serialize l'objet (utilise auto la méthode __serialize())
$john_serial = serialize($john);
var_dump($john_serial);
//Désieralizer (opération inverse): string -> instance d'objet
//Toujours préciser les classes autorisées ! (eviter PHP Object Injection)
$john_unserial = unserialize($john_serial, ['allowed_classes' => [Person::class]]);
var_dump($john_unserial);



