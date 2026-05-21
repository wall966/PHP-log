<?php
require("employe.php");

$employe01 =new Employe("Jarry","Kurwa","12/11/1996","Dev Senior",100000,"Chef de projet");
$employe02 =new Employe("Megan", "Fox", "05/06/1992", "Dev Senior", 90000, "Chef de projet");
$employe03 =new Employe("Renier", "Silva", "01/02/2000", "Dev Pleno", 80000, "Adj de projet");
$employe04 =new Employe("Walter", "Nogueira", "24/03/2024", "Dev Junior", 20000, "Stagiaire");
$employe05 =new Employe("Alberto", "Ferreira", "24/03/2026", "Dev Junior", 23000, "Stagiaire");

$employe = array($employe01, $employe02, $employe03, $employe04, $employe05);




function  afficheEmploye($employe) {
    foreach ($employes as $employe) {
        echo $employe->getPrenom() . " " . $employe->getNom() . " a " . $employe->anneesDansEntreprise() . " années d'ancienneté. ".$employe->primeAnnuel();
    }
};
 
print "L'enterprise a ".count($employe)." employes";

