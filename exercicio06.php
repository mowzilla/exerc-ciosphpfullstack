<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 06</title>
</head>
<body>
    <?php include('funcoes.php'); ?>
    <h1>Exercício 06</h1>
    <h2>Verificar Senha</h2>
    <br>
    <form method="POST">
        <label id="globalLabel">Digite sua senha:</label>
        <input type="number" name="senha" id="globalinput">
        <br><br>
        <button type="submit">Verificar
            <?php
                $senha = $_POST['senha'];
                $verificar = validarSenha($senha);
            ?>
        </button>
        <?php echo "$verificar" ?>
    </form>
    <br><br>
    <button id="btnVoltar"><a href="index.php">Voltar</a></button>
</body>
</html>