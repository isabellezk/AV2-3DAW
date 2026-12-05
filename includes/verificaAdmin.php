<?php
    session_start();

    // verificando se o usuário está conectado
    if (!isset($_SESSION['idUsuario'])) {

        header("Location: ../login.php");
        exit;
    }

    // verificando se o usuário é administrador
    if ($_SESSION['tipo'] != "admin") {

        header("Location: ../index.php");
        exit;
    }
?>