<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 07</title>
</head>
<body>
    <?php include ('funcoes.php'); ?>
    <h1>Exercício 07</h1>
    <h2>Verifica 2 horários e mostra qual o mais tarde</h2>
    <br>
    <form method="post">
        <label id="globalLabel">Informe o primeiro horario:</label>
        <input type="number" name="hora" id="globalinput">
        <br><br>
        <label id="globalLabel">Informe o segundo horario:</label>
        <input type="number" name="hora2" id="globalinput">
        <br><br>
        <button type="submit">Verificar
            <?php
                $primeiro = $_POST['hora'];
                $segundo = $_POST['hora2'];
                $verificar = maiorHorario($primeiro, $segundo);
            ?>
        </button>
        <?php echo $verificar; ?>
    </form>
    <br><br>
    <button id="btnVoltar"><a href="index.php">Voltar</a></button>
</body>
</html>