<?php
declare(strict_types=1);
/**
 * Exercícios (12)
 * 1.  Cria uma variável, atribui-lhe um int, depois uma string, depois um float, e mostra o var_dump
 *  de cada fase.
 * 2.  Prevê o resultado e confirma: "10" + 5, "10" . 5, "2.5" * 2, true + 1, null + 5.
 * 3.  Converte o texto "123abc" para inteiro e explica porque é que o resultado é o que é.
 * 4.  Converte o número 7.9 para inteiro. Arredondou ou cortou? Descobre.
 * 5.  Prevê o (bool) de cada valor e confirma: 0, "0", "", " ", "false", null, [], 0.0, -1.
 * 6.  Compara 5 == "5" e 5 === "5". Explica a diferença por palavras tuas.
 * 7.  Prevê e confirma: "abc" == 0, null == false, "1" == "01", 100 == "1e2", 0 == "".
 * 8.  Mostra o resultado de 0.1 + 0.2 e de 0.1 + 0.2 == 0.3. Depois compara com round(0.1 +
 * 0.2, 2) == 0.3.
 * 9.  Escreve "abc" + 1 num ficheiro e executa. Lê o erro. Depois trata-o com try { ... } catch
 * (TypeError $e) { ... }.
 * 10.  Usa intval, floatval e strval para converter "15", "2.5" e 100, e mostra var_dump dos
 * resultados.
 * 11.  Cria um ficheiro com declare(strict_types=1); e uma função dobro(int $n): int.
 * Chama-a com 5 e depois com "5".
 * 12.  Pede a um colega para escrever 5 expressões estranhas de conversão. Prevê os resultados no papel
 *  antes de os executar.
 */

//1.  Cria uma variável, atribui-lhe um int, depois uma string, depois um float, e mostra o var_dump de cada fase.
$number = 2;
var_dump($number);
$name = "Almeirindo";
var_dump($name);
$decimal = 0.3;
var_dump($decimal);
//2. Prevê o resultado e confirma: "10" + 5, "10" . 5, "2.5" * 2, true + 1, null + 5.
// "10" + 5 = 15
// "10" . 5 = "105" junta
// "2.5" * 2 = converte a string e calcula
// true + 1 = converte bool para inteiro e soma
// null + 5 = 5 converte bool para inteiro e soma
echo "10" + 5 . PHP_EOL;
echo "10" . 5 . PHP_EOL;
echo "2.5" * 2 . PHP_EOL;
echo true + 1  . PHP_EOL;
echo null + 5 .PHP_EOL;
//3.  Converte o texto "123abc" para inteiro e explica porque é que o resultado é o que é.
var_dump((int) "123abc"); //int 123
//4.  Converte o número 7.9 para inteiro. Arredondou ou cortou? Descobre.
var_dump((int) 7.9); // int 7
// 5.  Prevê o (bool) de cada valor e confirma: 0, "0", "", " ", "false", null, [], 0.0, -1.
var_dump((bool) 0); //false
var_dump((bool) "0"); //false
var_dump((bool) ""); //false
var_dump((bool) " "); //true
var_dump((bool) "false"); //true
var_dump((bool) null); //false
var_dump((bool) []); //false
var_dump((bool) 0.0); //false
var_dump((bool) -1); //true

//7.  Prevê e confirma: "abc" == 0, null == false, "1" == "01", 100 == "1e2", 0 == "".
// "abc" == 0  resultado false;
// null == false  resultado true;
//"1" == "01" resultado true
//100="1e2"
//0 == ""  resultado false

//8.Mostra o resultado de 0.1 + 0.2 e de 0.1 + 0.2 == 0.3. Depois compara com round(0.1 +0.2, 2) == 0.3.
$calculoUm= 0.1 + 0.2;
$calculoDois = 0.1 + 0.2 == 0.3; 

var_dump($calculoUm);
var_dump($calculoDois);

$calculoTres = round(0.1 + 0.2, 2) == 0.3;
var_dump($calculoTres);
/**funcao round - é utilizda quando queremos arredondar um numero
 * sintaxe
 * round(numero, precisao)
 * numero: é o numero que pretendemos arrendodar
 * precisao: quantas casas
 * atenção essa função arredonda com base na próximidade, ou seja:
 * se tiver um numero ex: 17,6
 * arredonda para 18, pois 6 esta próximo de sete e sete sendo o algarismo a seguir próximo de 8
 * 
 */

//
$arredondandoPorExcesso = 17.56;
echo round($arredondandoPorExcesso) . PHP_EOL;
$arredondandoPorDefeito = 17.36;
echo round($arredondandoPorDefeito) . PHP_EOL;

function olaMundo(){
   echo "Olá Mundo" . PHP_EOL; 
}
olaMundo();

function somar(int $a, int $b){
    return $a + $b . PHP_EOL;
}
$resultado = somar(10,10);
$dobroDafunçao = $resultado * 2;

echo $dobroDafunçao;
/*try e cacth
Estas duas estruturas permitem tratar determinados erros durante a execução do programa.

Pensa nesta situação:
- try: tenta executar um código que pode gerar um erro.
- catch: se acontecer um erro do tipo especificado, captura-o e executa um código

try {
    // Código que pode gerar um erro.

} catch (TypeError $e) {
    // Código executado quando acontece um TypeError.
} 

    Ou seja:
    TRY
    try {
    echo somar("texto", 10);
  }
Estamos a dizer ao PHP: tenta executar este código.

 E
    CATCH
     catch(TypeError $e){
        echo "Ocorreu um erro!";
     }
        Estamos a dizer: se acontecer um TypeError, captura-o e apresenta esta mensagem.
       
        E o que significa $e?
            É uma variável que recebe o objeto do erro capturado através dela podemos consultar informações sobre o problema:
                $e->getMessage();
                Devolve a mensagem do erro.
                -------------
                $e->getFile();
                Devolve o ficheiro onde aconteceu o erro.

                -------
                $e->getLine();
                Devolve a linha onde aconteceu o erro.
    */
//9.  Escreve "abc" + 1 num ficheiro e executa. Lê o erro. Depois trata-o com try { ... } catch (TypeError $e) { ... }.
$erroTratamento = "abc" + 1;
var_dump($erroTratamento);

try {
    $erroTratamento = "abc" + 1;
    var_dump($erroTratamento);
} catch(TypeError $e){
    echo "Ocorreu um erro!";
    echo PHP_EOL;
    echo "Mensagem: " .$e->getMessage();
    echo PHP_EOL;
    echo "Ficheiro: " .$e->getFile();
    echo PHP_EOL;
    echo "Linha: " .$e->getLine();
}

