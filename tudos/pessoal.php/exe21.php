    <?php
    $nomes = array();
    $valormin = 0;
    $valormax = 4;

    for ($i = 0; $i < 5; $i++) { 
        $nome = readline("Informe um nome:\n");
        array_push($nomes, $nome);
    }
    array_shift($nomes);
    $valormax--;

    $escolher = readline("Deseja acrescentar mais um nome à lista? (1 para Sim, 0 para Não): ");

    if ((int)$escolher === 1) {
        $novosNomes = readline("Informe o novo nome:\n");
        array_push($nomes, $novosNomes);
        $valormax++;
        echo "Nome adicionado com sucesso!\n";
    } else {
        echo "Entendido! Lista mantida.\n";
    }

    $ordem = readline("Informe a posição ($valormin a $valormax):\n");
    $indice = (int)$ordem;

    if ($indice >= $valormin && $indice <= $valormax && $indice < count($nomes)) {
        echo "Nome encontrado: " . $nomes[$indice] . "\n";
    } else {
        echo "Posição inválida! Tente novamente entre $valormin e $valormax.\n";
    }   
        echo "----------Lista de nomes---------\n";
    foreach ($nomes as $key) {
        echo($key);
    }
        echo "---------------------------------\n";