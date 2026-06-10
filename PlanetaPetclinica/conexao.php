<?php

$conexao = mysqli_connect(
    "localhost",
    "root",
    "",
    "planetapet"
);

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

?>