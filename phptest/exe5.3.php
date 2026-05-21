<?php

$num=readline("Entrez un chiffre");
$num=intval($num);
$num10=$num+10;

for (; $num<=$num10; $num++) {
    print $num;
    print PHP_EOL;
}
?>

