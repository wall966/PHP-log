<?php
$tableau=[10, 10, 10, 10, 10, 10];
$somme=0;
for($i=1; $i<count($tableau); $i++) {
    $somme+=$tableau[$i];
}
print($somme);
?>