<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 08</title>
</head>
<body>
    <?php include('funcoes.php'); ?>
    <h1>Exercício 08</h1>
    <h2>Calcule a média de 5 valores e retorne</h2>
    <br>
    <form method="POST">
        <label id="globalLabel">Insira o primeiro valor:</label>
        <input type="number" name="number1" id="globalinput">
        <br><br>
        <label id="globalLabel">Insira o segundo valor:</label>
        <input type="number" name="number2" id="globalinput">
        <br><br>
        <label id="globalLabel">Insira o terceiro valor:</label>
        <input type="number" name="number3" id="globalinput">
        <br><br>
        <label id="globalLabel">Insira o quarto valor:</label>
        <input type="number" name="number4" id="globalinput">
        <br><br>
        <label id="globalLabel">Insira o quinto valor:</label>
        <input type="number" name="number5" id="globalinput">
        <br><br>
        <button type="submit">Calcular
            <?php
                $primeiro = $_POST['number1'];
                $segundo = $_POST['number2'];
                $terceiro = $_POST['number3'];
                $quarto = $_POST['number4'];
                $quinto = $_POST['number5'];
                $media = calcularMedia($primeiro, $segundo, $terceiro, $quarto, $quinto);
            ?>
        </button>
        <?php echo $media ?>
    </form>
    <br><br>
    <button id="btnVoltar"><a href="index.php">Voltar</a></button>
</body>
</html>