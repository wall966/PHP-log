<?php


/*
$immatri=readline("Immatriculation: ");

 function verifImmaticulation($immatri) {
    $plaque='/[A-Z]{2}-[0-9]{3}-[A-Z]{2}/';
    if(preg_match($plaque,$immatri)) {
        return true;
    }
     return false;
*/
 


$immatri=readline("Immatriculation: ");

function validerPlaque($immatri) { 
    $immatri=strtoupper($immatri);
    $plaque ='/[A-Z]{2}-[0-9]{3}-[A-Z]{2}/';
    if (preg_match($plaque, $immatri)) {
        return true;
    }
    return false;
}   


print validerPlaque($immatri);
?>