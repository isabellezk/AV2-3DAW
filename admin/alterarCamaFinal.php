<?php
    include "../includes/verificaAdmin.php";    
    include "../includes/conexao.php";

    // recebendo os dados
    $id = (int) $_POST['id'];
    $numero = (int) $_POST['numero'];
    $tipo = $_POST['tipo'];
    $caracteristicas = mysqli_real_escape_string($con, $_POST['caracteristicas']);
    $status = $_POST['status'];

    // verificando se os dados informados são válidos
    if ($id <= 0 || $numero <= 0 ||
        ($tipo != "Individual" && $tipo != "Beliche superior" &&
        $tipo != "Beliche inferior") ||
        ($status != "Ativa" && $status != "Inativa")) {

        echo json_encode("Dados inválidos!");
        exit;
    }

    // buscando a cama
    $sql = "SELECT * FROM cama WHERE idCama = $id";
    $resultado = mysqli_query($con, $sql);

    if (mysqli_num_rows($resultado) == 0) {

        echo json_encode("Cama não encontrada!");
        exit;
    }

    // recuperando o id do quarto
    $linha = mysqli_fetch_assoc($resultado);
    $idQuarto = $linha['idQuarto'];

    // verificando se outra cama possui o mesmo número no quarto
    $sql = "SELECT * FROM cama
            WHERE idQuarto = $idQuarto
            AND numero = $numero
            AND idCama != $id";

    $resultado = mysqli_query($con, $sql);

    if (mysqli_num_rows($resultado) > 0) {

        echo json_encode("Já existe uma cama com esse número no quarto!");
        exit;
    }

    // alterando os dados da cama
    $sql = "UPDATE cama SET
            numero = $numero,
            tipo = '$tipo',
            caracteristicas = '$caracteristicas',
            status = '$status'
            WHERE idCama = $id";

    // executa o comando no banco
    $resultado = mysqli_query($con, $sql);

    if ($resultado) {
        $resp = "Cama alterada com sucesso!";
    } else {
        $resp = "Erro ao alterar cama!";
    }

    // enviando a resposta em formato JSON
    echo json_encode($resp);

    mysqli_close($con);
?>