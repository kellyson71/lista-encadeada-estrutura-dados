<?php

require_once __DIR__ . '/questao1.php';

$lista = new Lista();

echo "Inserindo elementos na lista...\n";
$lista->Inserir(5, 50);
$lista->Inserir(1, 10);
$lista->Inserir(3, 30);
$lista->Inserir(4, 40);
$lista->Inserir(2, 20);

echo "Lista ordenada (mostrarALL):\n";
foreach ($lista->mostrarALL() as [$v1, $v2]) {
    echo "  ($v1, $v2)\n";
}

echo "\nTamanho da lista: " . $lista->Tamanho() . "\n";

echo "\nExiste (3, 30)? " . ($lista->Existe(3, 30) ? "sim" : "nao") . "\n";
echo "Existe (99, 99)? " . ($lista->Existe(99, 99) ? "sim" : "nao") . "\n";

$noBuscado = $lista->Buscar(4);
if ($noBuscado !== null) {
    [$v1, $v2] = $lista->ObterValor($noBuscado);
    echo "\nBuscar(4) encontrou o no ($v1, $v2)\n";

    $proximo = $lista->ObterProximo($noBuscado);
    if ($proximo !== null) {
        [$pv1, $pv2] = $lista->ObterValor($proximo);
        echo "Proximo no apos (4, 40) e ($pv1, $pv2)\n";
    }

    $lista->AlterarNo($noBuscado, 4, 400);
    echo "No (4, 40) alterado para (4, 400)\n";
}

echo "\nLista apos alteracao:\n";
foreach ($lista->mostrarALL() as [$v1, $v2]) {
    echo "  ($v1, $v2)\n";
}

echo "\nExcluindo o no com valor1 = 1...\n";
$lista->Excluir(1);

echo "\nLista final:\n";
foreach ($lista->mostrarALL() as [$v1, $v2]) {
    echo "  ($v1, $v2)\n";
}

echo "\nTamanho final da lista: " . $lista->Tamanho() . "\n";
