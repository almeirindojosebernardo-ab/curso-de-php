<?php
//2.Variáveis e tipos de dados primitivos no php
//Variaveis são blocos que permitem guardar alguma informação na memória e perceber de que tipo elas são.
//OBJECTIVO: Criar variáveis, conhecer os 5 tipos primitivos, usar constantes e inspeccionar valores com var_dump.


//2.1 O que é uma variável?
/*
Uma variável é uma caixa com nome onde guardas um valor para usar depois. Em PHP, o nome da
variável começa sempre com $.
 */


$nome = "Joana";
$idade = 25;

echo $nome . PHP_EOL;
echo $idade . PHP_EOL;

//O sinal = aqui não significa igual. Significa atribuir: guarda o valor da direita na variável da esquerda.

//Regras para nomes de variáveis
/**
* Começam com $, seguido de uma letra ou _ (nunca número).
* Só podem ter letras, números e _ (sem espaços nem hífens).
* Maiúsculas e minúsculas contam: $nome e $Nome são variáveis diferentes.
* Usa nomes claros: $precoFinal é melhor que $pf. Escolhe um estilo ($precoFinal ou
* $preco_final) e mantém-no sempre. ATT: Camel Case: $precoFinal e Saneke Case: $preco_final
* Evita acentos nos nomes de variáveis ($preco em vez de $preço).
 * 
 */

//2.2 Os tipos de dados primitivos
/**
 * string  texto "Olá", "PHP", "25"
 * int     Números inteiros 10, -2, 0, 1500
 * float   Números decimais 1.75, 3.14, -0.5
 * bool    Verdadeiro ou falso    true, false
 * null    ausência de valor       null
 * 
 * Repara: os números decimais usam ponto (1.75) e não vírgula. Os textos vão sempre entre aspas
 */

//2.3 Descobrir o tipo de var_dump e gettype

$nome = "Almeirindo";
$idade = 20;
$altura = 1.75;
$estudante = true;
$telefone = null;


var_dump($nome);
var_dump($idade);
var_dump($altura);
var_dump($estudante);
var_dump($telefone);
echo gettype($altura);

/**var_dump mostra o tipo e o valor. (gettype devolve double para floats, por razões históricas.) É a
tua melhor amiga para perceber o que o PHP está a fazer.*/

//2.4 Constantes
/**
 * Uma constante é como uma variável cujo valor nunca muda. Não leva $, e por convenção escreve-se
 * em MAIÚSCULAS.
 */

const IVA = 14;
define('MOEDA', 'Kz');

echo " IVA: " . IVA ."%" . PHP_EOL;
echo "Moeda: " . MOEDA . PHP_EOL;

//2.5 Verificar variáveis
$x = null;

var_dump(isset($x));  //false (issiet é false se for null)
var_dump(is_null($x)); //true
var_dump(isset($naoExiste)); //false, sem erro

$nomeC = "Almeirindo Bernardo"; 
unset($nomeC); //remove a varável
var_dump(isset($nome)); 
//2.6 Interpolação: variáveis dentro do texto

$NomeCompleto = "Almeirindo de Carvalho Bernardo";
$Idade = 20;

echo "O" . $NomeCompleto . "tem " . $idade . "anos" . PHP_EOL;  //concatenação
echo "A $NomeCompleto tem $Idade anos" . PHP_EOL; //interpolação
echo "Daqui a 1 ano: {$idade} anos" .PHP_EOL;    //com chavetas

//ATENÇÃO: A interpolação só funciona com aspas duplas. Com aspas simples, o PHP mostra o texto literal $nome.

