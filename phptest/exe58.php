<?php
$position=0;
$nombremax=0;
    for ($i=1; $i<=20; $i++) {
        
     $plusgrand = readline("Entre le nombre numero ".$i.":");
       if ($plusgrand>$nombremax) {
        $nombremax = $plusgrand; 
        $position =$i;
     } 
    }  
    print "Le plus grande est le nombre est ".$nombremax; 
    print "position numero ".$position.PHP_EOL;    
?>