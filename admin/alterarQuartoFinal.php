<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";

    $id = (int) $_POST['id'];
    $numero = (int) $_POST['numero'];
    $capacidade = (int) $_POST['capacidade'];
    $descricao = mysqli_real_escape_string($con, $_POST['descricao']);
    $valorDiaria = (float) $_POST['valorDiaria'];
    $status = $_POST['status'];

    // verificando se os dados informados são válidos
    if ($id <= 0 || $numero <= 0 || $valorDiaria <= 0 ||
        ($capacidade != 4 && $capacidade != 8 && $capacidade != 12) ||
        ($status != "Ativo" && $status != "Inativo")) {

        echo json_encode("Dados inválidos!");
        exit;
    }

    // banheiro conforme a regra
    if ($capacidade == 8) {
        $banheiro = "Nao";
    } else {
        $banheiro = "Sim";
    }

    // verificando a quantidade de camas do quarto
    $sql = "SELECT * FROM cama WHERE idQuarto = $id";
    $resultado = mysqli_query($con, $sql);

    if (mysqli_num_rows($resultado) > $capacidade) {

        echo json_encode("O quarto possui mais camas que a capacidade informada!");
        exit;
    }

    // alterando os dados do quarto
    $sql = "UPDATE quarto SET
            numero = $numero,
            capacidade = $capacidade,
            banheiro = '$banheiro',
            descricao = '$descricao',
            valorDiaria = $valorDiaria,
            status = '$status'
            WHERE idQuarto = $id";

    // executa o comando no banco
    $resultado = mysqli_query($con, $sql);

    if ($resultado) {
        $resp = "Quarto alterado com sucesso!";
    } else {
        $resp = "Erro ao alterar quarto!";
    }

    // enviando a resposta em formato JSON
    echo json_encode($resp);

    mysqli_close($con);
?>