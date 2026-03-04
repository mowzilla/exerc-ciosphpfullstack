<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 03</title>
</head>
<body>
    <?php include('funcoes.php'); ?> <!--Chamar os métodos-->
    <h1>Exercicio 03</h1>
    <h2>Verifica se um número está dentro de 100 a 200</h2>
    <br>
    <form method="POST">
        <label id="globalLabel">Primeiro número: </label>
        <input type="number" name="primeiroNumero" id="globalinput">
        <br><br>
        <label id="globalLabel">Segundo número: </label>
        <input type="number" name="segundoNumero" id="globalinput">
        <br><br>
        <label id="globalLabel">Número de busca: </label>
        <input type="number" name="terceiroNumero" id="globalinput">
        <br><br>
        <button type="submit">Calcular
            <?php
                $primeiroNumero = $_POST['primeiroNumero'];
                $segundoNumero = $_POST['segundoNumero'];
                $numero = $_POST['terceiroNumero'];
                $resultado = verificarNumero($primeiroNumero, $segundoNumero, $numero);
            ?>
        </button>
        <?php
            if($resultado == true){
                echo "O $numero está no intervalo entre $primeiroNumero e $segundoNumero";
            
            }
            else{
                echo "O $numero não está no intervalo entre $primeiroNumero e $segundoNumero";
            }
        ?>
    </form>
    <br><br>
    <button id="btnVoltar"><a href="index.php">Voltar</a></button>
</body>
</html>