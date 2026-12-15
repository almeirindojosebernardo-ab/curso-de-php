<?php
declare(strict_types=1);
/*
MÓDULO 4
Ler e trabalhar com variáveis
Entrada de dados no terminal e no navegador, e funções de texto
OBJECTIVO: Pedir dados ao utilizador, converter o que ele escreve, juntar textos e usar as funções de
texto mais comuns.
 */
//4.1 Ler dados no terminal
$nome_completo = readline("Qual é o teu nome? ");
echo "Olá, $nome_completo!" . PHP_EOL;

$idade = (int) readline("Que idade tens? ");
$altura = (float)  readline("Qual é a tua altura: ");

echo "Daqui a 10 anos terás " . ($idade + 10) . " anos " .PHP_EOL;
var_dump($altura);




