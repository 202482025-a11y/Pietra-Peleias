<?php

include("conexao.php");

$nomeCliente = $_POST['nomeCliente'];
$nomePet = $_POST['nomePet'];
$idadePet = $_POST['idadePet'];
$racaPet = $_POST['racaPet'];

$sql = "INSERT INTO pets(nome_cliente, nome_pet, idade_pet, raca_pet)
VALUES('$nomeCliente', '$nomePet', '$idadePet', '$racaPet')";

if(mysqli_query($conexao, $sql)){
    echo "Cadastro realizado com sucesso!";
}else{
    echo "Erro ao cadastrar: " . mysqli_error($conexao);
}

?>