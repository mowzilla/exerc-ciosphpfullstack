<!DOCTYPE html>
<html lang="py_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 02</title>
</head>
<body>
    <?php include('funcoes.php'); ?>
    <h1> Exercício 02 </h1>
    <h2> Verifique se um ano é bissexto! </h2>
    <br>
    <form method="POST">
        <label id="globalLabel">Informe o ano: </label>
        <input type="number" name="ano" id="globalinput"/>
        <br><br>
        <button type="submit">Calcular
            <?php
                $num1 = $_POST['ano'];
                $bissexto = bissexto($num1);
            ?>
        </button>
        <?php echo $bissexto; ?>
    </form>
    <br><br>
    <button id="btnVoltar"><a href="index.php">Voltar</a></button>  
</body>
</html>