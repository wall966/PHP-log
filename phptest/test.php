<?php
$nom="Jérôme";
$i=0;

for($i=0;$i<10;$i++) {
    print $i;
    print PHP_EOL;
}

$saisie=readline("Entrez votre prénom :");

if ($saisie=="Jérôme") {
    print "Allez mon grand, fais ton URSSAF";
} else {
    print "Bientôt le muguet";
}
$chiffre=20;
$saisie=readline("Devinez un chiffre :");
$saisie=intval($saisie);
while ($saisie!=$chiffre) {
    if ($saisie>$chiffre) {
        print "C'est plus petit.";
    } else if ($saisie<$chiffre) {
        print "C'est plus grand.";
    }
    $saisie=readline("Essayez à nouveau :");
}
print "Bien joué";




?>