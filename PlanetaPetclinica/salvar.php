<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexao.php");

$nomeCliente = $_POST['nomeCliente'];
$nomePet = $_POST['nomePet'];
$idadePet = $_POST['idadePet'];
$racaPet = $_POST['racaPet'];
$senha = $_POST['senha'];
$confirmarSenha = $_POST['confirmarSenha'];

if ($senha != $confirmarSenha) {
    die("As senhas não coincidem!");
}

$sql = "INSERT INTO cadastro_pet
(nome_cliente, nome_pet, idade_pet, raca_pet, senha)
VALUES
('$nomeCliente', '$nomePet', '$idadePet', '$racaPet', '$senha')";

$resultado = mysqli_query($conexao, $sql);

if($resultado){

    echo "SALVOU COM SUCESSO!<br>";
    echo "ID GERADO: " . mysqli_insert_id($conexao);

} else {

    echo "ERRO: " . mysqli_error($conexao);

}
$sql = "INSERT INTO cadastro_pet
(nome_cliente, nome_pet, idade_pet, raca_pet, senha)
VALUES
('$nomeCliente', '$nomePet', '$idadePet', '$racaPet', '$senha')";

$resultado = mysqli_query($conexao, $sql);

if($resultado){

    echo "SALVOU COM SUCESSO!<br>";
    echo "ID GERADO: " . mysqli_insert_id($conexao);

} else {

    echo "ERRO: " . mysqli_error($conexao);

}

?>