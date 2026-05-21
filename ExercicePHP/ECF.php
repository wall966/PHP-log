<?php
 
 class Product {
        private string $nom;
        private float $price;
        private bool $promotion;
        private float $discount;
        private Category $category;
         

        public function __construct(
            string $nom,
            Category $category,
            float $price,
            bool $promotion,
            float $discount,              
        ) {
            $this -> nom=$nom;  
            $this -> category=$category;        
            $this -> price=$price;
            $this -> promotion=$promotion;
            $this -> discount=$discount;
              

        }
        public function getNom() {return $this->nom;}
        public function setNom($nom) {$this->nom=$nom;
        }
        public function getPrice() {return $this->price;}
        public function setPrice($price) {$this->price=$price;
        }
        public function getPromotion() {return $this->promotion;}
        public function setPromotion($promotion) {$this->promotion=$promotion;
        }
        public function getDiscount() {return $this->discount;}
        public function setDiscount($discount) {$this->discount=$discount;
        }
        public function getCategory() {return $this->category;}
        public function setCategory(Category $category) {$this->category=$category;
        }    
        
        public function remiseProd() {
            $remise = $this->discount * $this->price / 100;   
            return $remise;
        }
};

class Category  {
    private string $nomCat;

    public function __construct(string $nomCat) {$this -> nomCat=$nomCat;}

    public function getNomCat() {return $this->nomCat;}
    public function setNomCat($nomCat) {$this->nomCat=$nomCat;}
};


$eletronics = new Category("Eletronics");
$maison = new Category("Maison");



$product01 = new Product("Iphone", $eletronics , 43.00, true, 4);
$product02 = new Product("Black-Berry", $eletronics , 43.00, false, 0);
$product03 = new Product("Nokia", $eletronics , 43.00, true, 7);
$product04 = new Product("Armoire", $maison , 640.00, false, 0);
$product05 = new Product("Table", $maison, 220.00, true, 3);

$products=array($product01, $product02, $product03, $product04, $product05);




// exercise 4
function productsPromotion($products) {
    foreach ($products as $produto) {
        if ($produto->getPromotion() == true){
            echo "En promotion ".$produto->getNom().PHP_EOL;
        } else {
           print "";
        }
    }
};
productsPromotion($products);

print "------------------" . PHP_EOL;


// exercise 5
function productsAvecRemise($products) {
    foreach ($products as $produto) {
        if ($produto->getPromotion() == true){
            echo $produto->getNom()." "."Montant sans remise: ".$produto->getPrice()." Euros"." "."Avec remise: ".$produto->getPrice() - $produto->remiseProd()." Euros".PHP_EOL;
        } else {
           print "";
        }
    }
};
productsAvecRemise($products);

print "------------------" . PHP_EOL;


// exercise 6
usort($products, function($a,$b) {
    return strcmp($a->getNom(), $b->getNom());
});
foreach ($products as $produto) {
    echo  $produto->getNom().PHP_EOL;
};

print "------------------" . PHP_EOL;

// exercise 7


usort($products, function($a,$b) {
return strcmp($a->getNom(), $b->getNom());
});

$cat01 = [];
$cat02 = [];
foreach ($products as $produto) {
    if($produto->getCategory()->getNomCat() == "Eletronics") {
        $cat01[] = $produto->getNom();
    } else {
        $cat02[] = $produto->getNom(); 
    }
}
print "Dans la categorie Electronics" . PHP_EOL;
print implode(PHP_EOL, $cat01) . PHP_EOL;
print "" . PHP_EOL;
print "Dans la categorie Maison" . PHP_EOL;
print implode(PHP_EOL, $cat02) . PHP_EOL;





   






?>