<?php 
class Employe {

    private $nom;
    private $prenom;
    private $dateDembauche;
    private $fonction;
    private $salaire;
    private $service;
    private Agence $agence;
    private array $enfants;

    public function __construct($nom, $prenom, $dateDembauche, $fonction, $salaire, $service, $agence, $enfants) {
        $this -> nom=$nom;
        $this -> prenom=$prenom;
        $this -> dateDembauche=$dateDembauche;
        $this -> fonction=$fonction;
        $this -> salaire=$salaire;
        $this -> service=$service;
        $this-> agence=$agence;
        $this-> enfants=$enfants;
    }

    public function getNom() {return $this->nom;
    }
    public function setNom($nom) {$this->nom=$nom;
    }
    public function getPrenom() {return $this->prenom;
    }
    public function setPrenom($prenom) {$this->prenom=$prenom;
    }
    public function getDateDembauche() {return $this->dateDembauche;
    }
    public function setDateDembauche($dateDembauche) {$this->dateDembauche=$dateDembauche;
    }
    public function getFonction() {return $this->fonction;
    }
    public function setFonction($fonction) { $this->fonction=$fonction;
    }
    public function getSalaire() {return $this->salaire;
    }
    public function setSalaire($salaire) { $this->salaire=$salaire;
    }
    public function getService() {return $this->service;
    }
    public function setService($service) {$this->service=$service;
    }
    public function getAgence () {return $this->agence;
    }
    public function setAgence($agence) {$this->agence=$agence;
    }
    public function getEnfants () {return $this->enfants;
    }
    public function setEnfants($enfants) {$this->enfants=$enfants;
    }

   
    
    //Pour calculer les annes dans l'enterprise
    public function anneesDansEntreprise() {
        $dateDebut  = DateTime::createFromFormat('d/m/Y', $this->dateDembauche);
        $aujourdhui = new DateTime();
        $difference = $aujourdhui->diff($dateDebut);

        return $difference->y;
    }
/*
    // Pour calculer le prime annuel 
    public function primeAnnuel() {
        $today =  "30/11"; //date("d/m");
        $jourDuVersement = "30/11";
        $primme = $this-> salaire * 5 / 100;
        $primme += $this-> salaire * $this->anneesDansEntreprise() * 0.02;
        if ($today == $jourDuVersement) {
            return "Leur prime annuel est de " . $primme;
        } else {
            return  "La prime annuel sera verse a partir du 30 novembre de chaque annee.";
        }
    }
*/
    public function primeAnnuel() {
      $primme = $this-> salaire * 5 / 100;
      $primme += $this-> salaire * $this->anneesDansEntreprise() * 0.02;
        return $primme;
    }

}

class Agence {
    private $nomEnterprise;
    private $adresse;
    private $codePostal;
    private $ville;
    private $ticketResto;

    public function __construct($nomEnterprise, $adresse, $codePostal, $ville, $ticketResto) {
    $this -> nomEnterprise=$nomEnterprise;
    $this -> adresse=$adresse;
    $this -> codePostal=$codePostal;
    $this -> ville=$ville;
    $this -> ticketResto=$ticketResto;

    }

    public function getNomEnterprise() {return $this->nomEnterprise;
    }
    public function setNomEnterprise($nomEnterprise) {$this->nomEnterprise=$nomEnterprise;
    }
    public function getAdresse() {return $this->adresse;
    }
    public function setAdresse($adresse) {$this->adresse=$adresse;
    }public function getCodePostal() {return $this->codePostal;
    }
    public function setCodePostal($codePostal) {$this->codePostal=$codePostal;
    }
    public function getVille() {return $this->ville;
    }
    public function Ville($ville) {$this->ville=$ville;
    }
    public function getTicketResto() {return $this->ticketResto;
    }
    public function setTicketResto($ticketResto) {$this->ticketResto=$ticketResto;
    } 
}

class Enfants {
    private $nomEnfant;
    private $prenomEnfant;
    private $dateNaissance;

    public function __construct($nomEnfant, $prenomEnfant, $dateNaissance) {
        $this -> nomEnfant=$nomEnfant;
        $this -> prenomEnfant=$prenomEnfant;
        $this -> dateNaissance=$dateNaissance;
    }

     public function getNomEnfant() {return $this->nomEnfant;
    }
    public function setNomEnfant($nomEnfant) {$this->nomEnfant=$nomEnfant;
    }
    public function getPrenomEnfant() {return $this->prenomEnfant;
    }
    public function setPrenomEnfant($prenomEnfant) {$this->prenomEnfant=$prenomEnfant;
    }
    public function getDateNaissance() {return $this->dateNaissance;
    }
    public function setDateNaissance($dateNaissance) {$this->dateNaissance=$dateNaissance;
    }

    public function chequeNoel() {
        $dateDebut  = DateTime::createFromFormat('d/m/Y', $this->dateNaissance);
        $aujourdhui = new DateTime();
        $difference = $aujourdhui->diff($dateDebut);
        return $difference->y;
   }
   
}

$enfant01=new Enfants("Junin", "Do grau", "23/02/2023");
$enfant02=new Enfants("Sergin", "Mao Lisa", "02/05/2020");
$enfant03=new Enfants("Pe", "De Pano", "30/11/2019");
$enfant04=new Enfants("Tiao", "Chifrudo", "19/10/2001");
$enfant05=new Enfants("Cachorro", "Caramelo", "09/06/2010");
$enfant06=new Enfants("bruna", "Cara", "09/12/2010");
$enfant07=new Enfants("Melo", "Franco", "09/06/2015");
$enfant08=new Enfants("Silva", "Lolo", "09/06/2019");

$enfantesPP = array($enfant01, $enfant02);
$enfantesMM = array($enfant08, $enfant07);
$enfantesGG = array($enfant06, $enfant05);
$enfantesXS = array($enfant03, $enfant04);


$agence01=new Agence("Google", "11 Rue du Colonel Fabien", "75000", "Paris", "Pas de ticket");
$agence02=new Agence("IBM", "17 Rue du Vagabond ", "34000", "Montpellier", "Ticket repas");
$agence03=new Agence("COCA COLA", "25 Boulevard de Ciprien", "32000", "Toulouse", "Pas de ticket");
$agence04=new Agence("Looking Martin", "69 Avenue de la vie", "13000", "Marseille", "Ticket repas");
$agence05=new Agence("GM", "32 Rue des Etoiles", "55000", "Perpignan", "Pas de ticket");

$employe01 =new Employe("Jarry","Kurwa","12/11/1996","Dev Senior",100000,"Chef de projet ", $agence01, $enfantesPP);
$employe02 =new Employe("Megan", "Fox", "05/06/1992", "Dev Senior", 90000, "Chef de projet ", $agence02,[]);
$employe03 =new Employe("Renier", "Silva", "01/02/2000", "Dev Pleno", 80000, "Senior ", $agence03, $enfantesXS);
$employe04 =new Employe("Walter", "Nogueira", "24/03/2024", "Dev Junior", 20000, "Stagiaire ", $agence04, $enfantesGG);
$employe05 =new Employe("Alberto", "Ferreira", "24/03/2026", "Dev Junior", 23000, "Stagiaire ", $agence05, $enfantesMM);

$employes = array($employe01, $employe02, $employe03, $employe04, $employe05);

$agences = array($agence01, $agence02, $agence03, $agence04, $agence05);


/*

// Affiche les employes
function  afficheEmploye($employes) {
   

    //Pour trier les employes par l'apha... strcasecmp(compare les strings et ignore maj/min ) strcmp(pour comparer les strings sensivel mi/maj)
    usort($employes, function ($a, $b) {
        return strcasecmp($a->getNom(), $b->getNom());
   });


    // Pour afficher les employes et les annes de anciennete. 
    foreach ($employes as $employe) {
        echo $employe->getNom() . " " . $employe->getPrenom() . " a " . $employe->anneesDansEntreprise() . " années d'ancienneté. ".$employe->primeAnnuel()."\n";
    }
};
afficheEmploye($employes);
*/
/*
// Afficher pour l'ordre service
function  afficheService($employes) {
      //Pour trier les employes par l'apha... strcasecmp(compare les strings et ignore maj/min ) strcmp(pour comparer les strings sensivel mi/maj)
    usort($employes, function ($a, $b) {
        return strcasecmp($a->getService(), $b->getService());
   });

    // Pour afficher les employes et les annes de anciennete. 
    foreach ($employes as $employe) {
        echo $employe->getNom() . " " . $employe->getPrenom() . " a " . $employe->anneesDansEntreprise() . " années d'ancienneté. ".  $employe->getService() . $employe->primeAnnuel()." ".$employe->getAgence()->getNomEnterprise()."\n";
    }
};
afficheService($employes);
*/

//Prime

/*
//masse salariel
function coutTotale($employes) { 
    $total=0;
    foreach ($employes as $employe) {
         $total += $employe->getSalaire(); 
         $total += $employe->primeAnnuel();         
    }
    return $total; 
}
print "A masse salariale est de ".coutTotale($employes)." euros";
*/

/*
//ticket repas 6 exercixe
function afficheTicket($employes) {
    foreach ($employes as $employe) {
        echo $employe->getNom() . " " . $employe->getPrenom() . " ."." Enterprise: ". $employe->getAgence()->getNomEnterprise()." ".$employe->getAgence()->getTicketResto()."\n";
    }
};
afficheTicket($employes);



//Cheque Vacances exercice 7
function chequeVacances($employes) {
    foreach ($employes as $employe) {
        if ($employe->anneesDansEntreprise() > 1 ) {
            echo  $employe->getNom() . " " . $employe->getPrenom() ." Cheque vacances OUI".PHP_EOL;
        }  else {
           echo  $employe->getNom() . " " . $employe->getPrenom() ." Cheque vacances NON".PHP_EOL;
        }
    }

} 
chequeVacances($employes);
*/

// cheque Noel exeercice 8



/*

function partageCheque($employes) {
    foreach ($employes as $employe) {
        $enfants = $employe->getEnfants();

        $cheque20 = 0;
        $cheque30 = 0;
        $cheque50 = 0;

        foreach ($enfants as $enfant ) {
            $age = $enfant->chequeNoel();

            if ($age <= 10 ) {
                $cheque20++;
            } else if ($age <=15) {
                $cheque30++;
            } else if ($age <= 18) {
                $cheque50++;
            }
        } 
        $totalCheques = $cheque20 + $cheque30 + $cheque50;

        echo  $employe->getNom(). " ". $employe->getPrenom()." ".PHP_EOL;

        if ($totalCheques > 0 ) {
            echo "Cheque Noel OUI" . PHP_EOL;

            if ($cheque20 > 0) {
                echo $cheque20 . " cheques de 20 eures".PHP_EOL;
            }
            if ($cheque30 > 0) {
                echo $cheque30 . " cheques de 30 eures".PHP_EOL;
            }
            if ($cheque50 > 0) {
                echo $cheque50 . " cheques de 50 eures".PHP_EOL;
            }
        } else {
            echo "Cheque de NOEL NON". PHP_EOL;
        }
    }
} 
partageCheque($employes);
*/ 

class Directeur {

    private $nom;
    private $prenom;
    private $dateDembauche;
    private $salaire;
    public function getNom() {return $this->nom;
    }
    public function setNom($nom) {$this->nom=$nom;
    }
    public function getPrenom() {return $this->prenom;
    }
    public function setPrenom($prenom) {$this->prenom=$prenom;
    }
     public function getDateDembauche() {return $this->dateDembauche;
    }
    public function setDateDembauche($dateDembauche) {$this->dateDembauche=$dateDembauche;
    }
     public function getSalaire() {return $this->salaire;
    }
    public function setSalaire($salaire) { $this->salaire=$salaire;
    }

     public function __construct($nom, $prenom, $dateDembauche, $salaire) {
        $this -> nom=$nom;
        $this -> prenom=$prenom;
        $this -> dateDembauche=$dateDembauche;
        $this -> salaire=$salaire;
     }

    public function anneesDans() {
        $dateDebut  = DateTime::createFromFormat('d/m/Y', $this->dateDembauche);
        $aujourdhui = new DateTime();
        $difference = $aujourdhui->diff($dateDebut);

        return $difference->y;
    }

public function primeAnnuelPdg() {
        $today =  "30/11"; //date("d/m");
        $jourDuVersement = "30/11";
        $primme = $this-> salaire * 7 / 100;
        $primme += $this-> salaire * $this->anneesDans() * 0.03;
        if ($today == $jourDuVersement) {
            return "Leur prime annuel est de " . $primme;
        } else {
            return  "La prime annuel sera verse a partir du 30 novembre de chaque annee.";
        }
    }


}
$pdg =new Directeur("Dart", "Vader", "05/06/1980", 100000);



function calculePdg($pdg) {
        echo "Le primme du PDG est de ".$pdg->primeAnnuelPdg(); 
    }

echo calculePdg($pdg);





?>
