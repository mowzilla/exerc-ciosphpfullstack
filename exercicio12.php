<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 12</title>
</head>
<body>
    <?php include('funcoes.php'); ?>
    <h1>Exercício 12</h1>
    <h2>Verificar se um número é par ou ímpar</h2>
    <br>
    <form method="POST">
        <label id="globalLabel">Insira um número:</label>
        <input type="number" name="number" id="globalinput">
        <br><br>
        <button type="submit">Verificar
            <?php
                $num = $_POST['number'];
                $verParImpar = verParImpar($num);
            ?>
        </button>
        <?php echo $verParImpar; ?>
    </form>
    <br><br>
    <button id="btnVoltar"><a href="index.php">Voltar</a></button>
</body>
</html>