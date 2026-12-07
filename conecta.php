<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
$bdServidor='127.0.0.1';
$bdUsuario='root';
$bdSenha='';
$bdBanco='agencia';
$conexao=mysqli_connect($bdServidor,$bdUsuario,$bdSenha,$bdBanco);
if($conexao===false){
    echo "Problemas para conectar no banco; ERRO: ";
    echo mysqli_connect_error();
}
else{ 
     echo "<div class='mensagem'>Seja bem-vindo!</div> <br><br><br>";
}

?>
<style>
        .mensagem{
            font-size: 30px;
            color:  #000000
            text-align: center;
            padding: 20px;
            width: 200px;
            height: 45px;
            background-color: #dcc0e9;
            margin: auto;
            border-radius: 15px;
        }
</style>
</body>
</html>