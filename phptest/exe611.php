<?php
$tableau1=[4, 8, 7, 12];
$tableau2=[3, 6];
$somma1=0;
$somma2=0;
$resultat=0;

for($i=0; $i<count($tableau1); $i++) {
   $somma1+=$tableau2[0]*$tableau1[$i];
}
for($i=0; $i<count($tableau1); $i++) {
   $somma2=$tableau2[1]*$tableau1[$i];
   $resultat= $somma1+=$somma2;
}
print($resultat);
?>