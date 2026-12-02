<?php

/**
 * Sur les types
 */

interface Payment{
    public function pay(); // une méthode abstraite
}

 //Une classe = un Type
 class PaymentPaypal implements Payment{
    public function pay(){
        echo "Paiement par Paypal". PHP_EOL;
    }
 }

 //Nouvelle implémentation
 class PaymentCB implements Payment{
    public function pay(){
        echo "Paiement par CB". PHP_EOL;
    }
 }

 class PaymentCheque implements Payment{
    public function pay(){
        echo "Paiement par Cheque". PHP_EOL;
    }
 }

//  $a = new A1(); //$a est de type A
//  $a2 = new A2();
//  var_dump($a instanceof A1); //inspecter le type d'un objet
//  var_dump($a instanceof b); //$a est aussi de type b !
//  var_dump($a instanceof c); //$a est aussi de type c !

 //==== CODE CLIENT ====

 //process n'a pas besoin de savoir que $o est un objet de type A1 ou A2 (ou A3 ou que sais-je)
 //tant que l'objet IMPLEMENTE L INTERFACE b (est de type b)
 function process(Payment $p){
    $p->pay();
 }

$paiments = [new PaymentPaypal(), new PaymentCB(), new PaymentCB(), new PaymentCheque()];

foreach($paiments as $paiment){
    process($paiment);
}