<?php
/**
* Exercícios (12)
* 1.  Declara as variáveis nome, idade, altura e estudante e mostra cada uma numa linha.
* 2.  Usa var_dump em cada variável do exercício 1 e anota o tipo de cada uma.
* 3.  Prevê o tipo de cada valor antes de confirmar com var_dump: 42, "42", 42.0, true, "true", null,
* "".
* 4.  Indica quais destes nomes de variáveis são inválidos e porquê: $meu_nome, $meuNome, $2idade,
* $meu nome, $total$, $_valor.
* 5.  Troca os valores de duas variáveis $a e $b usando uma terceira variável auxiliar.
* 6.  Mostra a frase O João tem 20 anos e mede 1.75 m usando interpolação com variáveis.
* 7.  Define a constante IVA com o valor 14 e mostra-a numa frase.
* 8.  Tenta alterar o valor de uma constante e lê com atenção a mensagem de erro do PHP.
* 9. Cria $preco = 1500.50 e $quantidade = 3. Usa var_dump em ambas e depois mostra o total
* (preço vezes quantidade).
* 10.  Cria uma variável com null e outra por definir. Testa as duas com isset() e is_null() e
* compara os resultados.
* 11.  Cria uma variável, mostra-a, usa unset() e tenta mostrá-la de novo. O que o PHP diz?
* 12.  Cria a ficha de um aluno com 6 variáveis (nome, idade, curso, média, bolseiro, cidade) e mostra-a
* formatada em várias linhas.
 */

// 1.  Declara as variáveis nome, idade, altura e estudante e mostra cada uma numa linha.
$nome = "Almeirindo";
$idade = "20";
$altura = 1.80;
$estudante = true;

echo $nome . PHP_EOL;
echo $idade . PHP_EOL;
echo $altura . PHP_EOL;

var_dump($nome);
var_dump($idade);
var_dump($altura);
var_dump($estudante);


//3.  Prevê o tipo de cada valor antes de confirmar com var_dump: 42, "42", 42.0, true, "true", null,
// "".
var_dump(42); // inteiro
var_dump("42"); // string
var_dump(42.0); // decimal
var_dump(true); // boolean
var_dump(null); // vazia
var_dump(""); // string


/*4.  Indica quais destes nomes de variáveis são inválidos e porquê: $meu_nome, $meuNome, $2idade,
*$meu nome, $total$, $_valor.
*$meu_nome aprovado pois usa a forma correta para declarar variáveis no  que a snake_case
*$meuNome camelCase
*errado: $total$
* $_valor
*/


//5.  Troca os valores de duas variáveis $a e $b usando uma terceira variável auxiliar.
$a = 10;
$b = 20;

$temp = $a;
$a = $b;
echo "a = $a, b = $b" . PHP_EOL; // a = 200, b = 10;
// 6.  Mostra a frase O João tem 20 anos e mede 1.75 m usando interpolação com variáveis

$nome = "Almeirindo";
$idade = 20;
$altura = 1.75;

echo ("O $nome tem $idade anos e mede $altura m" . PHP_EOL);


//7.  Define a constante IVA com o valor 14 e mostra-a numa frase.
const IVA = 14;
echo " IVA: " . IVA . "%" . PHP_EOL;
// IVA = 20; // PHP Parse error:  syntax error, unexpected token "=" in C:\Users\almei\Desktop\curso-de-php\modulo0\variaveisExercícios.php on line 77 

// 9.  Cria $preco = 1500.50 e $quantidade = 3. Usa var_dump em ambas e depois mostra o total (preço vezes quantidade).
$preco = 1500.50;
$quantidade = 3;
var_dump($preco);
var_dump($quantidade);

$total = $preco * $quantidade;
echo("O preco total é: $total " . PHP_EOL);

// 10.  Cria uma variável com null e outra por definir. Testa as duas com isset() e is_null() e
// compara os resultados.
$y = null;
var_dump(isset($y));
var_dump(is_null($y));
// 11.  Cria uma variável, mostra-a, usa unset() e tenta mostrá-la de novo. O que o PHP diz?
$x = true;
var_dump($x);
unset($x);
// var_dump($x); 
//PHP Warning:  Undefined variable $x in C:\Users\almei\Desktop\curso-de-php\modulo0\variaveisExercícios.php on line 97

//12.  Cria a ficha de um aluno com 6 variáveis (nome, idade, curso, média, bolseiro, cidade) e mostra-a formatada em várias linhas.
$nome = "Almeirindo Bernardo";
$idade = 20;
$curso = "Técnico de Informática";
$media = 17;
$bolseiro = true;
$cidade = "Luanda";
echo "Nome: $nome " . PHP_EOL . "Idade: $idade" . PHP_EOL . "Curso: $curso" . PHP_EOL . "Média: $media" . PHP_EOL . "Bolseiro: $bolseiro" . PHP_EOL . "Cidade: $cidade" ;
