<?php
//Arrêter de faire de la conversion implicite de type
declare(strict_types=1);

// Ce module présente les primitives de PHP

$secret = 10; //rand(1, 100);
$guess = NULL;

//Boucle while

// while ($guess != $secret) {
//     //"Cast" (conversion de type) de string vers int avec intval()
//     $guess = intval(readline("Saisir un entier : "));
// }

//Tableau associatif (map)
$arr = array(1, 2, 3); // [1, 2, 3]

//Une collection clé/valeur (map)
$map = [
    'green' => 'Vert',
    'blue' => 'Bleu',
    'red' => 'Rouge',
];
//Transformé en objet souvent par la suite

//Accès par clé
$rouge = $map['red'];

//Ajouter une clé/valeur à la fin
$map['yellow'] = "yellow";
var_dump($map);
//Réaffecter une valeur à la clé 'yellow'
$map['yellow'] = "Jaune";

var_dump(explode(" ", "Portez ce vieux whisky au juge blond qui fume"));
echo implode("|", $map);

//ROUGE, VERT, BLEU
$colors = ["rouge", "vert", "bleu"];

printf("\n");

//array_map et array_filter
//Mettre toutes les valeurs de $map en majuscules 
$colors_upper = [];
foreach ($colors as $color) {
    //Ajouter un élément à la fin de $colors_upper
    $colors_upper[] = strtoupper($color);
}
var_dump($colors_upper);

// Réécriture avec array_map
//Les fonctions peuvent être passées en argument à d'autres fonctions
$colors_upper = array_map(function ($x) {
    return strtoupper($x);
}, $colors);

var_dump($colors_upper);

//Fonctions avec "type hinting" propre à PHP (PHP 7) 
//Fonction ne retourne rien (: type retour)
function say_hello(): void{
    printf("Hello !\n");
}

//Une fonction RETOURNE TOUJOURS quelque chose. Une fonction 'void' retourne NULL
//On indique le type attendu des arguments
function create_message(string $first_name, string $last_name): string{
    return "hello $first_name $last_name !";
}

//Exécuter la fonction
// $result = say_hello();
// var_dump($result);

$message = create_message("john", "doe"); // "100"
echo $message;