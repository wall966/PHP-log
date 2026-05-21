<?php
$saisie=readline("Commencez par choisir la date en format jj/mm/aaaa: ");
function jourSemaine($saisie) {
 
$semaine = ["Dimanche","Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi","Samedi"];
$jourSemaine= date("w", strtotime($saisie));
return $semaine[$jourSemaine];


}

print(jourSemaine($saisie));

?>