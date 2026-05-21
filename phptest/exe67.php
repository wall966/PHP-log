<?php

$chiffre=[];
$result=0;

for ($i=1; $i<10; $i++) {   
    $note = readline("Tapez une mot:");  
    $chiffre[] = $note;
    $result += $note;
    
} 
print(var_dump((int) ($result/9)));
 
 
?>

