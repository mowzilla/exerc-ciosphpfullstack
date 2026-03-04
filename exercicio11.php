<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 11</title>
</head>
<body>
    <?php include('funcoes.php'); ?>
    <h1>Exercício 11</h1>
    <h2>Verificar pela idade e classificar se é criança, jovem, adulto ou idoso</h2>
    <br>
    <form method="POST">
        <label id="globalLabel">Insira a idade:</label>
        <input type="number" name="number" id="globalinput">
        <br><br>
        <button type="submit">Verificar
            <?php
                $idade = $_POST['number'];
                $verificarIdade = verificarIdade($idade);
            ?>
        </button>
        <?php echo $verificarIdade;?>
    </form>
    <br><br>
    <button id="btnVoltar"><a href="index.php">Voltar</a></button>
    
</body>
</html>