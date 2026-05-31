<?php
class Carro {
    private $modelo;
    private $marca;
    private $anoFabricacao;
    private $velocidadeMax;

    public function __construct($modelo, $marca, $anoFabricacao, $velocidadeMax) {
        $this->modelo = $modelo;
        $this->marca = $marca;
        $this->anoFabricacao = $anoFabricacao;
        $this->velocidadeMax = $velocidadeMax;
    }

    public function getModelo() {
        return $this->modelo;
    }

    public function getMarca() {
        return $this->marca;
    }

    public function getAnoFabricacao() {
        return $this->anoFabricacao;
    }

    public function getVelocidadeMax() {
        return $this->velocidadeMax;
    }

    public function info() {
        return "{$this->modelo} - {$this->marca}, fabricado em {$this->anoFabricacao}, com velocidade máxima de {$this->velocidadeMax} km/h.";
    }
}

// Função para ler dados do usuário
function lerCarro($num) {
    echo "Digite o modelo do carro {$num}: ";
    $modelo = trim(fgets(STDIN));

    echo "Digite a marca do carro {$num}: ";
    $marca = trim(fgets(STDIN));

    echo "Digite o ano de fabricação do carro {$num}: ";
    $ano = intval(trim(fgets(STDIN)));

    echo "Digite a velocidade máxima do carro {$num}: ";
    $velocidade = intval(trim(fgets(STDIN)));

    return new Carro($modelo, $marca, $ano, $velocidade);
}

// Criando 3 carros a partir da entrada do usuário
$carros = [];
for ($i = 1; $i <= 3; $i++) {
    $carros[] = lerCarro($i);
}

// Encontrando o mais rápido e o mais lento
$maisRapido = $carros[0];
$maisLento = $carros[0];

foreach ($carros as $c) {
    if ($c->getVelocidadeMax() > $maisRapido->getVelocidadeMax()) {
        $maisRapido = $c;
    }
    if ($c->getVelocidadeMax() < $maisLento->getVelocidadeMax()) {
        $maisLento = $c;
    }
}

// Saída
echo PHP_EOL . "O carro mais rápido é: " . $maisRapido->info() . PHP_EOL;
echo "O carro mais lento é: " . $maisLento->info() . PHP_EOL;
?>
