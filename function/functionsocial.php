<?php


function verifier($secuSociale): bool{
    $numbers = '/^[12]\s\d{2}\s(?:0[1-9]|[1-8]\d|9[0-5]|2[aAbB]|9[6-9])\s\d{3}\s\d{3}\s\d{2}$/';   

if (preg_match($numbers, $secuSociale)) {
    return false;
}

$space = str_replace(" ", "", $secuSociale);
$space = str_ireplace(['2A', '2B'], ['19', '18'], $space);

   $numero = substr($space, 0, 13); 
   $cle = intval(substr($space, 13, 2)); 

    $cleCalculee = 97 - (intval($numero) % 97);

    return $cle === $cleCalculee;
}

$secuSociale=readline("Digite votre numero de secu: ");
if (verifier($secuSociale)) {
    print "Correct";
} else {
    print "Mauvais";
}

?>