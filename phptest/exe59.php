<?php
$position=1;
$nombremax=1;
$i = 1;
$saisie= 1;

    while ($saisie!=0) {
     $saisie = readline("Entre le nombre numero ".$i.":");
     $saisie=intval($saisie);
     print $saisie;

     if ($saisie>=$nombremax) {
        $nombremax = $saisie; 
        $position = $i;
     } 
     $i++; 
    } 
     
    print "Le plus grande est le nombre est ".$nombremax; 
    print "position numero ".$position.PHP_EOL;    
?>