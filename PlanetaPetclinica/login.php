<?php

include("conexao.php");

$nome_cliente = $_POST['nome_cliente'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM clientes
WHERE nome_cliente='$nome_cliente'
AND senha='$senha'";

$resultado = mysqli_query($conexao,$sql);

if(mysqli_num_rows($resultado) > 0){

    header("Location: index.html");

}else{

    echo "Usuário ou senha inválidos.";

}

?>