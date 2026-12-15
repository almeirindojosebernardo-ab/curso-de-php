<?php
/*Exercícios (10)
1.Mostra a frase Olá, mundo! no terminal.
2.Mostra o teu nome completo numa linha e a tua cidade na linha seguinte, usando um único echo.
3.Cria um cartão de visita com 4 linhas (nome, profissão, email, telefone) usando \n.
4.Repete o exercício 3, mas usando PHP_EOL e concatenação com ponto.
5.Mostra exactamente: Ele disse: "PHP é fácil!" (com as aspas dentro da frase).
6.Mostra o caminho C:\Users\aluno\Documentos com as barras invertidas correctas.
7.Usa \t para mostrar uma tabela de 3 colunas (Produto, Preço, Quantidade) com 3 linhas de dados.
8.Desenha um triângulo de asteriscos com 4 linhas usando apenas echo (escreve linha a linha).
9.Usa heredoc para mostrar uma mensagem de 5 linhas à tua escolha (um poema, uma receita...).
10.Cria um ficheiro que mostre um <h1> e um parágrafo <p> usando echo, e abre-o no navegador com
php -S localhost:8000.
Soluções de exemplo – Módulo 1
ATENÇÃO: Tenta resolver sozinho primeiro. Só depois compara com estas soluções. Há muitas formas
certas de resolver o mesmo problema.
 * 
 */

//1.Mostra a frase Olá, mundo! no terminal.
echo("Olá Mundo!" . PHP_EOL);

//2.Mostra o teu nome completo numa linha e a tua cidade na linha seguinte, usando um único echo.
echo("Almeirindo Bernardo" . PHP_EOL . "Luanda" . PHP_EOL);

//3.  Cria um cartão de visita com 4 linhas (nome, profissão, email, telefone) usando \n
echo("Cartão de visita\n");
echo("Desenvolvedor\n");
echo( "almeirindobernardo@gmail.com\n");
echo("Telefone:944 846 745\n");
//4.  Repete o exercício 3, mas usando PHP_EOL e concatenação com ponto.
echo("Cartão de visita\n" . "Desenvolvedor\n" . "almeirindobernardo@gmail.com\n" . 944846745 );
//5.  Mostra exactamente: Ele disse: "PHP é fácil!" (com as aspas dentro da frase).
echo("Ele disse: \"PHP é fácil!\"" . PHP_EOL);
//6.  Mostra o caminho C:\Users\aluno\Documentos com as barras invertidas correctas.
echo("Caminho: C:\\Users\\aluno\\Documentos" . PHP_EOL);
//7.Usa \t para mostrar uma tabela de 3 colunas (Produto, Preço, Quantidade) com 3 linhas de dados.
echo("Produto\tPreço\tQtd" . PHP_EOL);
echo("Arroz\t1200\t2" . PHP_EOL);
echo("Feijão\t800\t5" .PHP_EOL);
echo("Ólei\t2500\t1" . PHP_EOL);
//8.Desenha um triângulo de asteriscos com 4 linhas usando apenas echo (escreve linha a linha).
echo "*" . PHP_EOL;
echo "**" . PHP_EOL;
echo "***" . PHP_EOL;
echo "****" . PHP_EOL;
//9.Usa heredoc para mostrar uma mensagem de 5 linhas à tua escolha (um poema, uma receita...)

//10.  Cria um ficheiro que mostre um <h1> e um parágrafo <p> usando echo, e abre-o no navegador com php -S localhost:8000