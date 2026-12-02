<?php

//Dans un script PHP

//Déclarer une variable
$message     = "Bienvenue à la formation Symfony";
echo gettype($message);

//Inspecter le contenu d'une variable : var_dump
var_dump($message);

//Tableaux PHP sont TRES (trop) puissants
$array = [1, 2, 3, [1, 2], "message", false];
var_dump($array);

//Opérateur concaténation de chaînes de caractères .
// PHP_EOL : constante native caractère fin de ligne
echo "Il y'a " . count($array) . " éléments dans le tableau" . PHP_EOL;

// Opérateurs (rapidement...)
var_dump(1 + 2 > 2 * 6);
var_dump(true && false); //ET logique. Surtout pas AND !
var_dump(true || false); //OU logique. Surtout pas OR !

//NULL = absence de valeur
$variable_nulle = NULL;

//Tester si une variable est NULL avec isset()

//Structure de contrôle if/else:
//Opérateur NON (!)
if (!isset($variable_nulle)) {
    echo "la variable est nulle" . PHP_EOL;
} else {
    echo "la variable n'est pas nulle" . PHP_EOL;
}

//Une constante est un symbole
define('NB_POSTS_PER_PAGE', 5);

//Opérateur ternaire, usage constante et opérateur modulo
echo NB_POSTS_PER_PAGE % 2 == 0 ? "paire" : "impaire";

//Opérateur comparaison
printf("Opérateurs de comparaison: \n");
echo 1 == "1" ? "oui" : "non" ; //comparaison par valeur uniquement (comparaison lâche)
echo 1 === "1" ? "oui" : "non"; //comparaison par valeur ET par type

printf("\nBoucles (itérer sur une collection)\n");

$colors = ["red", "blue", 'green'];

//Itérer sur un tableau (syntaxe 'C')
for($i = 0; $i < count($colors); $i++){
    //Accéder à l'élément $i de $colors: colors[$i]
    echo "index: {$i} : {$colors[$i]}" . PHP_EOL;
}

//foreach
foreach($colors as $color){
    echo "$color\n";
}
//foreach avec index
foreach($colors as $index => $color){
    echo "index: colors[{$index}] est égal à {$color}" . PHP_EOL;
}

//Tableau associatif (map)
//Fonctions