<?php 
require_once "Veiculo.php";

class Carro extends Veiculo
{
    private int $portas;
    
    public function __construct(string $marca, string $modelo, int $ano, int $portas) 
    {
        parent::__construct($marca, $modelo, $ano);
        $this->portas = $portas;
    }

    public function abrirPorta(int $porta) : string 
    {
        if ($porta > $this->portas) {
            return "Não é possível abrir a porta " . $porta . ", O carro tem apenas " . $this->portas . " Portas!";
        }
        else {
            return "A Porta " . $porta . " do carro " . $this->getMarca() . " " . $this->getModelo() . " foi aberta!";
        }
    }

    public function toString() : string 
    {
        return $this->getMarca() . ", " . $this->getModelo() . ", " . $this->getAno() . " Número de Portas: " . $this->portas . ", Velocidade atual: " . $this->getVelAtual() . "km/h";
    }    

}