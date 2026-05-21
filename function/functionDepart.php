<?php



function trouveDep($saisie){
    //ouverture du csv et return false si n'est pas trouver
    if(($ouvreCsv = fopen("departement.csv", "r")) !==false){
    //lecture ligne par ligne et devise par le separateur la virgule 
        while($dep =fgetcsv($ouvreCsv, 101, ",")) {
        //compare la colune avec la chiffre saisie
            if($dep[1]==$saisie) {
                print "Le departement est: ".$dep[2];
                return true;
                    
                }
        }
        return false;   
    }
}
       


$saisie=readline("Ecrivez le numero du Dep: ");
print trouveDep($saisie);
?>