<?php


$saisie=readline("Digite un nom de ville: ");


function nombrePersonnes($saisie) {
     $ville=0;
     require("tableau_datas.php");
     foreach($tableau as $value) {
        if (isset($value[2]) && $value[2] == $saisie) {
            $ville++;
        }
     }
     return $ville;
}
print nombrePersonnes($saisie);



?>