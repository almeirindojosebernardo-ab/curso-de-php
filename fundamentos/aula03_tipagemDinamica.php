<?php
declare(strict_types=1);
/***  Tipagem dinâmica e conversão de tipos
 *    Como o PHP decide (e muda) o tipo dos valores
 *    OBJECTIVO: Entender o que é tipagem dinâmica, prever conversões automáticas, converter tipos à 
 *    mão, usar === e conhecer o modo estrito.
 */

//3.1 O que é tipagem dinâmica?
/**
 * Em PHP não precisas de dizer o tipo da variável quando a crias. O PHP descobre pelo valor, e a
 * mesma variável pode mudar de tipo durante o programa:
 */

$x = 20;
var_dump($x);
$name = "Marta";
var_dump($name);
$bolseiro = true;
var_dump($bolseiro);

//Isto dá flexibilidade, mas também permite erros difíceis de ver. Por isso, no PHP moderno, escrevemos
// o código com cuidado e usamos tipos explícitos sempre que possível.

//3.2 Conversão automática (type juggling);
//Quando misturas tipos numa operação, o PHP tenta converter sozinho:
var_dump("10" + 5);  // int(15)     texto convertido em número
var_dump("3.5" + 1);   // float(4.5)
var_dump("10" . 5);  // string(3) "105"   o ponto junta textos
var_dump(1 + 1 . "5"); // string(2) "25"    soma primeiro, depois junta
var_dump(true + true); // int(2)
/**
 * ATENÇÃO: Em PHP 8, uma string que não é número ("abc" + 1) provoca um TypeError. Uma string
 * que começa por número ("5 maçãs" + 1) funciona, mas gera um aviso (Warning).
 */

//3.3 Conversão manual (cast)
//Para controlares tu a conversão, usa um cast:
var_dump((int) "459al");
var_dump((bool) "texto");
var_dump((float) 3);
var_dump((int) 3.99);
var_dump((string) true);
var_dump((string) false);

var_dump(intval("15"), floatval("2.5"), strval(100));

//3.4 O que o PHP considera falso (falsy)
// Quando um valor é usado numa condição, estes valores são tratados como false; todos os outros são true
//Valores falsos                                           Cuidado
//false, 0, 0.0, "" (vazio), "0", null, [] (array vazio)   "false", "0.0" e " " (espaço) são true!
var_dump((bool) "0"); //false
var_dump((bool) "false"); //true (é um texto não vazio!)
var_dump((bool) 0.0); //false
var_dump((bool) []);  //false
//3.5 Comparar: == e ===
//Operador    Significa                     Exemplo
//==          Igual no valor                (converte tipos se for preciso) 5 == "5" dá true
//===         Igual no valor e no tipo      5 === "5" dá false
//!=          Diferente no valor            5 != "5" dá false
//!==         Diferente no valor ou no tipo 5 !== "5" dá true
var_dump(5 == "5");        // true
var_dump(5 === "5");       // false
var_dump("1" == "01");     // true   (ambos viram número 1)
var_dump(null == false);   // true
var_dump(null === false);  // false
var_dump("abc" == 0);      // false  (em PHP 8; em PHP 7 era true!)
var_dump(0.1 + 0.2 == 0.3); // false  (precisão dos decimais

/** DICA:
 * Hábito moderno: usa sempre === e !== para comparar, a não ser que tenhas uma razão para o
 * contrário
 */
//3.6 Modo estrito: declare(strict_types=1)
//No topo do ficheiro, logo a seguir a <?php, podes ligar o modo estrito. Ele proíbe conversões
//automáticas quando chamas funções com tipos declarados

function dobro(int $numero){
    return $numero * 2;
}
echo dobro(5) . PHP_EOL; //10
//echo dobro("5") . PHP_EOL; //TypeError: é string, int
 /** Não te preocupes com a sintaxe das funções agora: vais aprendê-las mais à frente. O importante é
*  criares o hábito de colocar declare(strict_types=1); em todos os ficheiros novos.*/
