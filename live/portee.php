<?php

//Portée (scope) des variables
$a = "a";

function f(){
    // global $a;
    //Portée locale
    $a = "a de f";
    echo $a;
}

f();