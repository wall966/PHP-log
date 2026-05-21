<?php
$banane=20;
$pomme=30;
$poire=60;
$fraise=10;
$somme= $banane + $pomme + $poire + $fraise;

$moneieDonne=readline("Payement: ");
$troco = $moneieDonne - $somme;

$billet10 = floor($troco / 10);
$resto =  $troco % 10;

$billet5 = floor($resto / 5);
$piece = $resto  % 5;


print "Je vous dois comme  monneie: ".$troco.PHP_EOL;
print "Billets de 10: ".$billet10." Billets de 5: ".$billet5." Pieces: ".$piece;



?>