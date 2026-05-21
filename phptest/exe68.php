<?php

$tableau=[];
$nombrePositif=0;
$nombreNegatif=0;

for ($i=0;$i<6; $i++){
    $saisie=readline("Saisie une valeur: ");
    $tableau[] = $saisie;

    if ($saisie>=0) {
    $nombrePositif++;
} else if ($saisie<0) {
    $nombreNegatif++;
} 
}
print "Numeros positivos: ".$nombrePositif." Numeros negativos: ".$nombreNegatif;




?>