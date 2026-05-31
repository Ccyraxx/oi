<?php

$pessoa = [
        'nome' => readline("Nome: "),
        'idade' => readline("idade: "),
        'cidade' => readline("cidade: ")
];

$pessoa['idade'] = readline("Informe a nova idade: ");

print_r($pessoa);
print_r(array_keys($pessoa));
