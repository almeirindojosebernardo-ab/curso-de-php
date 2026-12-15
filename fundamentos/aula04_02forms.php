<?php
declare(strict_types=1);
//4.2 Ler dados num formulário web
/*No navegador, os dados chegam pelo formulário HTML. Com method="post" ficam em $_POST.
Guarda como formulario.php e executa com:
    php -S localhost:8000
    depois abrir no browser o URL:http://localhost:8000/aula04_01forms.php

    Entenda:
    • $_POST['nome'] lê o campo cujo name é nome.
    • ?? '' (null coalescing) usa texto vazio se o campo ainda não existir. É moderno e evita erros.
    • htmlspecialchars() protege o site contra código malicioso. Usa sempre ao mostrar dados do
      utilizador.
    • <?= $nome ?> é um atalho para <?php echo $nome; ?>.
*/
$nome= htmlspecialchars($_POST ['$nome'] ?? '');

?>
<form method="post">
 <input type="text" name="nome" placeholder="O teu nome">
 <button type="submit">Enviar</button>
</form>

<?php if($nome !== "" ): ?>
    <p>Olá, <?= $nome ?>!</p>
<?php endif; ?>

