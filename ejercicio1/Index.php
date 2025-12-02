<?php
require_once "Perro.php";
require_once "Gato.php";

$perro = new Perro("Firulais");
$gato  = new Gato("Misu");

echo $perro->nombre . " dice: " . $perro->hacerSonido() . "<br>";
echo $gato->nombre . " dice: " . $gato->hacerSonido();
?>
