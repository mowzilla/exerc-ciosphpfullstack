<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 05</title>
</head>
<body>
    <?php include ('funcoes.php'); ?>
    <h1>Exercício 05</h1>
    <h2>Escolha o número de 1 a 7 e retorna o dia da semana:</h2>
    <br>
    <form method='POST'>
        <label id="globalLabel">Informe um número</label>
        <input type="number" name="numero" id="globalinput">
        <br><br>
        <button type="submit">Verificar
            <?php
                $num = $_POST['numero'];
                $resultado = diaDaSemana($num);
            ?>
        </button>
        <?php echo $resultado; ?>
    </form>
    <br><br>
    <button id="btnVoltar"><a href="index.php">Voltar</a></button>
</body>
</html>