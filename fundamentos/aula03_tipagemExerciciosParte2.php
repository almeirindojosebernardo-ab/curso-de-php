<?php
declare(strict_types=1);
//Continuação de exercicios praticando PHP fundamentails
/*11.  Cria um ficheiro com declare(strict_types=1); e uma função dobro(int $n): int.
Chama-a com 5 e depois com "5".
*/

/*
function dobro(int $n){
    return $n . PHP_EOL;
}

echo dobro("e");
*/

//12.  Pede a um colega para escrever 5 expressões estranhas de conversão. Prevê os resultados no papel
//antes de os executar.

var_dump((bool) "0");
var_dump((int) 9.9);
var_dump((float) 2);
var_dump((string) 23);
var_dump((string) false);