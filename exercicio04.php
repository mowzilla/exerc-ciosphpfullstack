<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 04</title>
</head>
<body>
    <?php include ('funcoes.php'); ?>
    <h1>Exercício 04</h1>
    <h2>Verificar se o cidadão pode votar ou não</h2>
    <br>
    <form method="POST">
        <label id="globalLabel">Informe sua idade:</label>
        <input type="numer" name="idade" id="globalinput">
        <br><br>
        <button type="submit">Calcular
            <?php
                $idade = $_POST['idade'];
                $resultado = podeVotar($idade);
            ?>
        </button>
    </form>
    <h1>
        <?php echo $resultado;?>
    </h1>
    <br><br>
    <button id="btnVoltar"><a href="index.php">Voltar</a></button>
</body>
</html>