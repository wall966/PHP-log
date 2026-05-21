<?php

$chiffre=[];
$result=0;
$somme=0;



for ($i=1; $i<10; $i++) {   
    $note = readline("Tapez une numero:");  
    $chiffre[] = $note;
    $result += $note;  
    $somme=((int) ($result/9));   
}

$plusMoyenne=0;

for ($i=0; $i<count($chiffre); $i++) {    
    if ($chiffre[$i]>$somme) {
      $plusMoyenne++;
    }     
}

print("La moyennne est de: ".$somme.PHP_EOL);
print("La quantite de numeros plus grands que la moyenne est: ".$plusMoyenne);



//print("La moyenne est de: ".$somme);

 
//je besoin prendre le resultat de la moyenne et compare avec la saisie e afficher les plus grands

 
//si chiffre[] >moyennne
//alors plusmoyenne++
?>