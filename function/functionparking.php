<?php

$saisie=readline("Entrez le nom dun parking: ");
 function dispoReel($saisie) {
    $infoParking =[];
     

    if(($ouvreCsv = fopen("occupation-parkings-temps-reel.csv", "r")) !==false){ 
        while(($parking = fgetcsv($ouvreCsv, 1000, ";"))!==false) { 
            if($parking[1]==$saisie) { 
            $infoParking[] = $parking[4].[6];     
                }
        }  
        fclose($ouvreCsv);  
    }
    

    foreach ($infoParking as $info) { 
      print $info.PHP_EOL;

    }
}
$saisie=readline("Ecrivez le numero d'une ville: ");
trouveDep($saisie);




?>