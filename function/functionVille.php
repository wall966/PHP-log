<?php

function trouveDep($saisie) {
    $toutLesVilles=[]; // guarde le valeur du array (plusieurs villes du meme departement)

    if(($ouvreCsv = fopen("villes_france.csv", "r")) !==false){ //ouvre et lise le fichier csv

        while(($ville = fgetcsv($ouvreCsv, 1000, ","))!==false) { //lise ligne pour ligne et separe les parties(utilise le virgule como reference)
            if($ville[1]==$saisie) { //ville reçois le numero du dep et cherche dans la colune saisie
            $toutLesVilles[] = $ville[5];     //ville cherche dans la position 5
                }
        }  
        fclose($ouvreCsv); // stop la lecture 
    }
    

    foreach ($toutLesVilles as $villas) { // imprime les villes 
      print $villas.PHP_EOL;

    }
}
$saisie=readline("Ecrivez le numero d'une ville: ");
trouveDep($saisie);


?>