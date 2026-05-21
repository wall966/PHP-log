<?php

$num=readline("Entrez un chiffre");
$num=intval($num);
$somme=0;

for ($i=1; $i<=10; $i++) {
    if ($num) {
       print $num." x ".$i." = ".$num*$i.PHP_EOL;
        } 
   
}


?>
