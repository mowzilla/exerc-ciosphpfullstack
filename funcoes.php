<?php

    //1. Exercício 01

    function exercicio01($num1, $num2){
        return "A soma é: ".((int)$num1 + (int)$num2);
    }//fim do exercício01  
    
    function subtrair($num1, $num2){
        return "A subtração é: ".((int)$num1 - (int)$num2);
    }//fim do método

    function multiplicacao($num1, $num2){
        return "A multiplicação é: ".((int)$num1 * (int)$num2);
    }//fim da multiplicação

    function divisao($num1, $num2){
        if($num2 == 0){
            return "Impossível dividir por zero!";
        }else if($num1 < 0 || $num2 < 0){
            return "Impossível dividir por número negativo!";
        }else{
            return "A divisão é: ".((int)$num1 / (int)$num2);
        }//fim do if
    }//fim do método

    function potencia($num1,$num2){
        if($num2 < 0){
            return "Impossível calcular a potência!";
        }else{
            return "A potência é: ".pow((int)$num1, (int)$num2);
        }//fim do if
    }//fim do potencia

    function raiz($num1){
        if($num1 < 0){
            return "Impossível calcular raiz de número negativo!";
        }else{
            return "A raiz é: ".sqrt((int)$num1);
        }//fim do if
    }//fim do método

    //2. Verifique se um ano é bissexto. 
    function bissexto($num1){
        if($num1 % 4 == 0 && $num1 % 100 != 0){
            return "O ano é bissexto!";
        }else{
            return "O ano não é bissexto!";
        }
    }//fim do bissexto

    //3. Verificar se um número está entre 100 e 200
    function verificarNumero($inicio, $fim, $num){
        for($i=$inicio;$i<=$fim;$i++){
            if($i==(int)$num){
                return true;
            }
        }
        return false;
    }//fim método

    //4. Leia a idade e verifique se pode votar: >=16 e <18 facultativo; >=18 obrigatório;
    function podeVotar($idade){
        if($idade >= 16 && $idade < 18){
            return "Você pode votar (Voto facultativo)";
        }
        else if($idade >= 18){
            return "Voce TEM que votar!";
        }
        else{
            return "Você NÃO precisa votar!";
        }
    }//fim método

    //5. Leia um número de 1 a 7 e mostre o dia da semana
    function diaDaSemana($num){
        switch($num){
            case 1:
                return "Domingo";
                break;
            case 2:
                return "Segunda";
                break;
            case 3:
                return "terça-feira";
                break;
            case 4:
                return "quarta-feira";
                break;
            case 5:
                return "Quinta-feira";
                break;
            case 6:
                return "Sexta-feira";
                break;
            case 7:
                return "Sábado";
                break;
            default:
                return "O número informado está invalido";
                break;
        }
    }

    //6. Verifique se uma senha digitada é válida

    function validarSenha($senha){
        $senhaBD = 1234;
        if($senhaBD == $senha){
            return "Senha correta, acesso autorizado!";
        }
        else{
            return "Senha inválida, tente novamente";
        }

    }//fim validarSenha

    //7. Leia 2 horários e determine qual é mais tarde.

    function maiorHorario($primeiro, $segundo){
        if($primeiro > $segundo){
            return "$primeiro é maior que o $segundo";
        }
        else{
            return "$segundo é maior que o $primeiro";
        }
    }//fim maiorHorario

    //8. Leia 5 números e calcule a média

    function calcularMedia($primeiro, $segundo, $terceiro, $quarto, $quinto){
        $media = ($primeiro + $segundo + $terceiro + $quarto + $quinto)/5;
        return "A média dos números é $media";
    }//fim calcularMedia

    //9. Leua números até que a soma ultrapasse 100



    //10. Solicite senhas aaté que uma válida seja informada.



    //11. Classifique uma pessoa com base na idade: criança, jovem, adulto, idoso.

    function verificarIdade($idade){
        if($idade <18){
            $retorno = "Criança";
            return "Essa pessoa é uma $retorno";
        }
        else if($idade >= 18 && $idade <= 40){
            $retorno = "Jovem";
            return "Essa pessoa é $retorno";
        }
        else if($idade > 40 && $idade < 65){
            $retorno = "Adulto";
            return "Essa pessoa é $retorno";
        }
        else if($idade >= 65){
            $retorno = "Idoso";
            return "Essa pessoa é um $retorno";
        }
    }//fim verificarIdade

    //12. Verifique se um número é par ou ímpar.

    function verParImpar($num){
        if($num % 2 == 0){
            return "Esse número é par";
        }
        else{
            return "Esse número é ímpar";
        }
    }// fimverParImpar










?>