<?php
    session_start();

    // verificando se o usuário está conectado
    if (!isset($_SESSION['idUsuario'])) {

        header("Location: ../login.php");
        exit;
    }

    // verificando se o usuário é cliente
    if ($_SESSION['tipo'] != "cliente") {

        header("Location: ../index.php");
        exit;
    }
?>