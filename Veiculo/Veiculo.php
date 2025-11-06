<?php
class Veiculo
{
    private string $marca;
    private string $modelo;
    private int $ano;
    private int $velAtual;

    public function __construct(string $marca, string $modelo, int $ano) 
    {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
        $this->velAtual = 0;
    }

    public function getMarca() : string 
    {
        return $this->marca;
    }

    public function setMarca(string $marca) : void 
    {
        $this->marca = $marca;
    }

    public function getModelo() : string 
    {
        return $this->modelo;
    }

    public function setModelo(string $modelo) : void 
    {
        $this->modelo = $modelo;
    }

    public function getAno() : int 
    {
        return $this->ano;
    }

    public function setAno(int $ano) : void 
    {
        $this->ano = $ano;
    }

    public function getVelAtual() : int 
    {
        return $this->velAtual;
    }

    public function acelerar(int $vel) : void 
    {
        if ($vel > 0) {
            $this->velAtual += $vel;
        }
        else {
            throw new InvalidArgumentException("Velocidade Inválida.");
        }
    }

    public function frear(int $vel) : void 
    {
        if ($vel < 0) {
            throw new InvalidArgumentException("Velocidade Inválida.");
        }
        else {
            $this->velAtual -= $vel;
        }
    }

    public function toString() : string 
    {
        return $this->marca . ", " . $this->modelo . ", " . $this->ano . ", Velocidade atual: " . $this->velAtual . "km/h";
    }

}