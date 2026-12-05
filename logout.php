<?php
    session_start();

    // limpando os dados da sessão
    session_unset();

    // encerrando a sessão
    session_destroy();

    // direcionando para a página inicial
    header("Location: index.php");

    exit;
?>