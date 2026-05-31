<?php

class Pessoa {

    private $nome;
    private $idade;
    private $cpf;
    
    public function exibir(){
        print("\n--- DADOS DA PESSOA ---\n");
        print("Nome: " . $this->nome . "\n");
        print("Idade: " . $this->idade . " anos\n");
        print("CPF: " . $this->formatarCPF() . "\n");
    }

    private function formatarCPF(){
        return substr($this->cpf, 0, 3) . '.' . 
               substr($this->cpf, 3, 3) . '.' . 
               substr($this->cpf, 6, 3) . '-' . 
               substr($this->cpf, 9, 2);
    }

    public function falar($mensagem){
        print($this->nome . " falou: \"" . $mensagem . "\"\n");
    }

    public function andar($passos){
        print($this->nome . " deu " . $passos . " passos.\n");
    }
    
    public function getNome()
    {
        return $this->nome;
    }
    public function setNome($nome): self
    {
        $this->nome = $nome;
        return $this;
    }

    public function getIdade()
    {
        return $this->idade;
    }
    public function setIdade($idade): self
    {
        $this->idade = $idade;
        return $this;
    }

    public function getCPF()
    {
        return $this->cpf;
    }
    public function setCPF($cpf): self
    {
        $this->cpf = $cpf;
        return $this;
    }
}

class Funcionario extends Pessoa {

    private $cargo;
    private $salario;

    public function exibir(){
        // Executa o exibir da classe Pessoa (Pai) primeiro
        parent::exibir();
        // Adiciona as informações exclusivas de Funcionário
        print("Cargo: " . $this->cargo . "\n");
        print("Salário: R$ " . number_format($this->salario, 2, ',', '.') . "\n");
    }

    // Getters e Setters de Funcionario
    public function getCargo()
    {
        return $this->cargo;
    }
    public function setCargo($cargo): self
    {
        $this->cargo = $cargo;
        return $this;
    }

    public function getSalario()
    {
        return $this->salario;
    }
    public function setSalario($salario): self
    {
        $this->salario = $salario;
        return $this;
    }
}

print("\n=== CADASTRO DE PESSOA COMUM ===\n");
$pessoa = new Pessoa();
$pessoa->setNome(readline("Nome da Pessoa: "));
$pessoa->setIdade(readline("Idade da Pessoa: "));
$pessoa->setCPF(readline("CPF da Pessoa (somente números): "));

print("\n=== CADASTRO DE FUNCIONÁRIO ===\n");
$funcionario = new Funcionario();

$funcionario->setNome(readline("Nome do Funcionário: "));
$funcionario->setIdade(readline("Idade do Funcionário: "));
$funcionario->setCPF(readline("CPF do Funcionário (somente números): "));

$funcionario->setCargo(readline("Cargo: "));
$funcionario->setSalario(readline("Salário: "));

print("\n=================================");
$pessoa->exibir();

print("\n=================================");
$funcionario->exibir();

print("\n=================================");
echo "\n--- AÇÕES DA PESSOA ---\n";
$falaDoUsuario = readline("O que a " . $pessoa->getNome() . " deve falar? ");
$passosDoUsuario = readline("Quantos passos ela deve dar? ");
print("\n");

$pessoa->falar($falaDoUsuario);
$pessoa->andar($passosDoUsuario);