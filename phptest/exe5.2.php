<?php
$a=15;
$saisie=readline("Entrez un chiffre entre 10 et 20 :");
$saisie=intval($saisie);
while ($saisie != $a) {
    if ($saisie == $a) {
    print "Bravo, vous avez trouvé le chiffre !";
 } else if ($saisie < $a) {
    print "C'est plus grand.";
 } else if ($saisie > $a) {
    print "C'est plus petit.";
 }
    $saisie=readline("TENTA DENOVO3.");
}
print "Bravo, CARAI";
?>