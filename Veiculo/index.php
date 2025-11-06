<?php 
require_once "Veiculo.php";
require_once "Carro.php";
require_once "Moto.php";

echo "<h2>Instanciações</h2>";
$carro1 = new Carro("Toyota", "Corolla", 2020, 4);
$moto1 = new Moto("Yamaha", "MT-07", 2018);

echo $carro1->toString() . "<br>";
echo $moto1->toString() . "<br>";

echo "<h2>Tests</h2> <hr>";

echo $carro1->acelerar(50);
echo "Velocidade do {$carro1->getModelo()} após acelerar: {$carro1->getVelAtual()}km/h <br>";
echo $carro1->abrirPorta(1) . "<br>";

$moto1->acelerar(30);
echo "Velocidade da {$moto1->getModelo()} após acelerar: {$moto1->getVelAtual()}km/h <br>";
echo $moto1->empinar();

$carro1->frear(20);
$moto1->frear(20);
echo "<hr>";
echo "Velocidade do {$carro1->getModelo()} após frear: {$carro1->getVelAtual()}km/h <br>";
echo "Velocidade da {$moto1->getModelo()} após frear: {$moto1->getVelAtual()}km/h <br>";
echo "<hr>";
echo "<p>Tentando empinar: </p>";
echo $moto1->empinar();