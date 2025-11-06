<?php 
require_once "Veiculo.php";

class Moto extends Veiculo 
{
    public function __construct(string $marca, string $modelo, int $ano)
    {
        parent::__construct($marca, $modelo, $ano);
    }

    public function empinar() : string 
    {
        if ($this->getVelAtual() > 20) {
            return "A " . $this->getMarca() . " " .$this->getModelo() . " tá empinando pae! À " . $this->getVelAtual() . "km/h ainda fih";
        }
        else {
            return "Num vai da não";
        }
    }
}