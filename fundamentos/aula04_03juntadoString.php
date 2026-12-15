<?php
//4.3 Juntar textos: concatenação e interpolação
$nome = "Almeirindo";
$curso = "Informática";

echo "Aluno:  " . $nome . ", curso: " . $curso . PHP_EOL;
echo "Aluno:  $nome, curso: $curso" . PHP_EOL;

//4.4 Funções de texto mais usadas
/*
 Função                 | O que faz                                |  Exemplo e resultado
 strlen($t)             | Numero de bytes                          |   strlen("abc") dá 3
 mb_strlen($t)          | Número de caracteres(usa com acentos);   |   mb_strlen("Foguetão") dá 1
 mb_strtoupper($t)      | Tudo em maiúsculas                       |   mb_strtoupper("alMei") dá ALMEI
 mb_strtolower($t)      | Tudo em minúculas                        |   mb_strtolower("ALmei") dá almei
 ucfirst($t)            | A primeira letra maiúscula               |   ucfirst("almei") dá Almei
 trim($t)               | Remove espaços no início e no fim        |   trim(" oi ") dá oi
 str_replace(a, b,$t)   | Troca a por b                            |   str_replace(" ", "-", "a b"); dá a-b
 str_contains($t, x)    | Contém X? (PHP);                         |   str_contains("a@b" , "@") dá true
 substr($t, i, n)       | Pedaço do texto                          |   substr("abcdef", 1, 3) dá bcd
 str_repeat($t, n);     | Repete n vezes                           |   str_repeat("*", 3) ***
 str_pad($t, n, c, tipo)| Preenche até n caracteres                |   str_pad("7", 3, "0", STR_PAD_RIGHT) 700


 ATT:
 str_pad(string, tamanho_final, preenchimento, direção);
 substr($texto, inicio, tamanho);
 */
$name = "Almeirindo";
$email = "AlmeirindoBernardo@gmail.com";
$inicialM = "almei";
$espacoInicioFim = " Olá Mundo ";
$substituicaoEspaco = "Almeirindo Bernardo";
$contemA= "Almeirindo";
$pedacoTexto = "abcdef";
$repetindoTexto = "Almeirindo";
$preenche = "7";
 echo strlen($name) . PHP_EOL; // saída 10 pois contem 10 letras no meu nome.
 echo mb_strtoupper($name) . PHP_EOL; // saída ALMEIRINDO
 echo mb_strtolower($email) . PHP_EOL; // saída almeirindobernardo@gmail.com
 echo ucfirst($inicialM) . PHP_EOL;  // saída Almei
 echo trim($espacoInicioFim) .PHP_EOL; // saída "Olá Mundo"
 echo str_replace(" ", "-", $substituicaoEspaco) . PHP_EOL; // saída "Almeirindo-Bernardo"
 var_dump(str_contains($contemA, "a")); // saída false, pq o PHP diferencia maiúsculas e minúsculas a isso chama-se case sensitive
 echo substr($pedacoTexto, 2) . PHP_EOL; // saída cdef
 echo str_repeat($repetindoTexto, 4) . PHP_EOL; // AlmeirindoAlmeirindoAlmeirindoAlmeirindo
 echo str_pad($preenche, 3, "0", STR_PAD_RIGHT) .PHP_EOL;

 
