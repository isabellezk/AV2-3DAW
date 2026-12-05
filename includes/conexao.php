<?php
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $banco = "albergue";

    $con = mysqli_connect($servidor, $usuario, $senha, $banco);

    if (!$con) {
        die("Erro na conexão!");
    }
?>