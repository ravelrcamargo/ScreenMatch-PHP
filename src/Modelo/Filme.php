<?php

class Filme{
    
    private array $notas;

    public function __construct(
        public readonly String $nome,
        public readonly int $anoLancamento,
        public readonly String $genero
    ){
        $this->notas = [];
    }


    public function avalia(float $nota):void{
        $this ->notas[] = $nota;
    }

    public function media():float{
        $somaNotas = array_sum($this->notas);//soma elas 
        $quantidadeNotas = count($this->notas); //quantas quantos foram passadas

        return $somaNotas / $quantidadeNotas;
    }
}