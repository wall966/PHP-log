<?php

//les feries  fixes d'abord
$data =readline("Digite une date (dd/mm/yyyy) : ");

function verificationFerie($data) {
    $data=substr($data,0,5);
    $feriesFixes = [
        "01/01",
        "01/05",
        "08/05",
        "14/07",
        "15/08",
        "01/11",
        "11/11",
        "25/12"
    ];

    if (in_array($data,$feriesFixes)==true) {
        return true;
    } else {
        return false;
    }
}

$resultat=verificationFerie($data);

if ($resultat==true) {
    print "Férié";
} else {
    print "Jour ordinaire";
}






?>

