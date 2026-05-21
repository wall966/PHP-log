<?php
$joursFeries=[
    "01/01/2026 - Jour de l'An",
    "01/05/2026 - Fête du Travail",
    "08/05/2026 - Victoire 1945",
    "14/07/2026 - Fête Nationale",
    "15/08/2026 - Assomption",
    "01/11/2026 - Toussaint",
    "11/11/2026 - Armistice 1918",
    "25/12/2026 - Noël"
];
$menu=readline("Digite 1 : ");
$menu=intval($menu);

function afichageMenu($menu) {
 if ($menu!=1) {
        print_r($joursFeries);
    }
     

};








?>