<?php
//Mostrar texto com echo e print

echo("Olá Mundo");
print "Isto também funciona";
echo "Varios" . "Almei" . "Node";

//Como usar quebra de linha no PHP
//O ponto (.) serve para concatenar (juntar) textos. Vais usá-lo muitas vezes.
//DICA: PHP_EOL é a forma mais moderna e portável de quebrar linhas, porque funciona igual em Windows, Linux e macOS. Usa-a como hábito.
echo("Linha 1 \n");
echo("Linha 2" . PHP_EOL);
echo("Linha 3<br>");
echo("Linha 4". PHP_EOL . "Linha 5" .PHP_EOL);

//Aspas simples e aspas duplas
/**
 * 
 * 1.3 Aspas simples e aspas duplas
 *                              Aspas simples '...'         Aspas duplas "..."
 *Interpreta \n, \t?            Não, mostra tal como está         Sim
 *Interpreta variáveis ($nome)? Não                               Sim
 *Velocidade                    Praticamente igual Praticamente igua
 *
 */
echo 'Aspas simples: \n não quebra a linha' . PHP_EOL;
echo "Aspas duplas: a linha quebra aqui \nE continua nesta" . PHP_EOL;

//Caracteres especiais(sequências de escape)
/**Código    O que faz
    \n       Nova linha
    \t      Tabulação (espaço grande, útil para alinhar colunas)
    \"      Aspas duplas dentro de aspas duplas
    \\      Barra invertida
    \$      Mostrar o símbolo $ em vez de uma variável
 * 
 */
echo "Ele disse: \"PHP é fácil!\"" .PHP_EOL;
echo "Caminho: C:\\Users\\aluno" .PHP_EOL;
echo "Produto\tPreço" .PHP_EOL;
echo "Feijão\t800 kz" .PHP_EOL;


//Texto em várias linhas: heredoc
//Quando precisas de um bloco grande de texto, o heredoc evita encher o código de \n:

$nome = "Ana";
echo <<<TEXTO
Olá, $nome!
Bem-vinda ao curso de PHP.
Esta mensagem tem várias linhas. 
TEXTO;
echo PHP_EOL;

//1.6 Comentários
//Comentários são notas para humanos. O PHP ignora-os.

//Comentário de uma linha
# Outra forma de comentar uma linha

/*
    Comentário
    de vários linhas
 */
echo "Os comentários";

/*
ERRO COMUM: Esquecer o ; no fim da instrução é o erro mais comum de quem começa. Se o
programa não corre, verifica primeiro os pontos e vírgulas.
 */
