<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>
   <style>
    body {
        background-color: #dcc0e9;
        font-family: Arial;
        text-align: center;
    }
</style>
   
<?php
include "conecta.php";

$id = $_POST['id'];
$nome = $_POST['nome'];
$destino = $_POST['destino'];
$descricao = $_POST['descricao'];
$duracao = $_POST['duracao'];
$valor = $_POST['valor'];
$sql = "UPDATE pacotes SET nome='$nome', destino='$destino', descricao='$descricao', duracao='$duracao', valor='$valor' WHERE id=$id";

$resultado = mysqli_query($conexao, $sql);
  if($resultado){     
   header("Location: index.php");}

?>
</body>
</html>