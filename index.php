<?php

$erro = null;
$resposta = null;
 if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $valorConta = floatval($_POST['valor_conta']) ?? "";
    $numeroPessoas = intval($_POST['numero_pessoas']) ?? "";
    var_dump(is_float($valorConta));
    var_dump(is_int($numeroPessoas));
    if(is_float($valorConta)){
        if(is_int($numeroPessoas) && $numeroPessoas !== 0){
            $valorPorPessoa = $valorConta / $numeroPessoas; 
            $resposta =  "Cada pessoas irá pagar: R$ $valorPorPessoa";
        }else{
            $erro = "Digite o formulário corretamente";
        }
    }else{
        $erro = "Digite o formulário corretamente";
    }
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conta Restaurante</title>
</head>
<body>
    
    <h1>Conta do Restaurante: </h1>
    <?php if($erro){
        echo "<p>$erro</p>";
    }?>
    <form action="" method="post">
        <div>
        <label for="valor_conta">Valor da conta:</label>
        <input type="number" id="valor_conta" name="valor_conta">
    </div>
    <div>
        <label for="numero_conta">Número de pessoas</label>
        <input type="number" id="numero_pessoas" name="numero_pessoas">
    </div>
    <input type="submit" value="Enviar">
    </form>
    <?php if($resposta){
        echo "<p>$resposta</p>";
    }?>
</body>
</html>