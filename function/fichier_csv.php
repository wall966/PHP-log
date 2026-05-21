<?php
$saisie=readline("Entres ton code de département :");

if (($handle = fopen("departement.csv", "r")) !== FALSE) {
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        if ($data[1]==$saisie) {
            print $data[2];
        }
    }
    fclose($handle);
}

?>