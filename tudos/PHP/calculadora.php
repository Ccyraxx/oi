<?php

class Calculadora{
    
    private $num1;
    private $num2;

    public function soma(){
        return $this->getNum1() + $this->getNum2();
    }
    public function substracao(){
        return $this->getNum1() - $this->getNum2();
    }
    public function multiplicado(){
        return $this->getNum1() * $this->getNum2();
    }
    public function divisao(){
        return $this->getNum1() / $this->getNum2();
    }
    public function resto(){
        return $this->getNum1() % $this->getNum2();
    }

    public function getNum1()
    {
        return $this->num1;
    }
    public function setNum1($num1): self
    {
        $this->num1 = $num1;
        return $this;
    }

    public function getNum2()
    {
        return $this->num2;
    }
    public function setNum2($num2): self
    {
        $this->num2 = $num2;
        return $this;
    }
}

$calculadora = new Calculadora();
$calculadora->setNum1(readline("Informe um numero!\n"));
$calculadora->setNum2(readline("Informe outro numero!\n"));
printf($calculadora->soma() . "\n");
printf($calculadora->substracao() . "\n");
printf($calculadora->multiplicado() . "\n");
printf($calculadora->divisao() . "\n");
printf($calculadora->resto() . "\n");