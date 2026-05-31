<?php
$arquivo = "nomes.txt";

// Função para adicionar nome
function adicionarNome($arquivo, $nome) {
    file_put_contents($arquivo, $nome . PHP_EOL, FILE_APPEND);
    echo "Nome '$nome' adicionado com sucesso!\n";
}

// Função para listar nomes
function listarNomes($arquivo) {
    if (file_exists($arquivo)) {
        $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        sort($linhas);

        echo "\nNomes em ordem alfabética:\n";
        foreach ($linhas as $nome) {
            echo $nome . "\n";
        }

        echo "\nTotal de nomes: " . count($linhas) . "\n";
    } else {
        echo "Arquivo não encontrado!\n";
    }
}

// Programa interativo
echo "Digite um nome para adicionar (ou deixe vazio para sair): ";
$nome = readline();

while (!empty($nome)) {
    adicionarNome($arquivo, $nome);
    echo "Digite outro nome (ou deixe vazio para sair): ";
    $nome = readline();
}

// Depois de adicionar, lista todos
listarNomes($arquivo);
?>
