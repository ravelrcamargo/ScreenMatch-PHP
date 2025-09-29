<?php

require __DIR__ . "/src/Modelo/Filme.php";

echo "Bem vindo ao Screen Matcho\n!";

$filme = new Filme(
    'Thor - Ragnarock',
    2021,
    'super-heroi'

);

$filme ->avalia(10);
$filme ->avalia(5);
$filme ->avalia(10);
$filme ->avalia(5);

var_dump($filme);

echo $filme->media(). "\n";

echo $filme->anoLancamento;
