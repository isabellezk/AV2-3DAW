<?php
    include "../includes/verificaCliente.php";
    include "../includes/conexao.php";

    date_default_timezone_set("America/Sao_Paulo");

    // recebendo os dados da consulta anterior
    $idQuarto = (int) $_GET['idQuarto'];
    $dataInicio = mysqli_real_escape_string($con, $_GET['dataInicio']);
    $dataFim = mysqli_real_escape_string($con, $_GET['dataFim']);
    $tipo = $_GET['tipo'];

    // validando o período
    if ($dataInicio < date("Y-m-d") || $dataFim <= $dataInicio) {
        echo "Período inválido!";
        exit;
    }

    // validando o tipo de reserva
    if ($tipo != "Cama" && $tipo != "Quarto") {
        echo "Tipo de reserva inválido!";
        exit;
    }

    // buscando os dados do quarto
    $sql = "SELECT * FROM quarto
            WHERE idQuarto = $idQuarto
            AND status = 'Ativo'";

    $resultado = mysqli_query($con, $sql);

    if (mysqli_num_rows($resultado) == 0) {
        echo "Quarto não encontrado!";
        exit;
    }

    $quarto = mysqli_fetch_assoc($resultado);

    // buscando as camas disponíveis no período
    $sqlCamas = "SELECT * FROM cama
                 WHERE idQuarto = $idQuarto
                 AND status = 'Ativa'
                 AND idCama NOT IN (
                     SELECT reserva_cama.idCama
                     FROM reserva_cama, reserva
                     WHERE reserva_cama.idReserva = reserva.idReserva
                     AND reserva.status != 'Cancelada'
                     AND reserva.dataInicio < '$dataFim'
                     AND reserva.dataFim > '$dataInicio'
                 )
                 ORDER BY numero";

    $resultadoCamas = mysqli_query($con, $sqlCamas);

    $quantidade = mysqli_num_rows($resultadoCamas);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do Quarto</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include "../includes/menuCliente.php"; ?>

    <main>

        <h2>Quarto <?php echo $quarto['numero']; ?></h2>

        <p>Capacidade: <?php echo $quarto['capacidade']; ?> camas</p>

        <p>Banheiro: <?php echo $quarto['banheiro']; ?></p>

        <p>Descrição: <?php echo htmlspecialchars($quarto['descricao']); ?></p>

        <p>Diária por cama: R$ <?php echo $quarto['valorDiaria']; ?></p>

        <p>Entrada: <?php echo date("d/m/Y", strtotime($dataInicio)); ?></p>

        <p>Saída: <?php echo date("d/m/Y", strtotime($dataFim)); ?></p>

        <hr>

        <h3>Camas disponíveis</h3>

        <?php
            // verificando se existem camas disponíveis
            if ($quantidade == 0) {
                echo "<p>Nenhuma cama disponível.</p>";
            }

            // exibindo as camas disponíveis
            while ($cama = mysqli_fetch_assoc($resultadoCamas)) {

                $idCama = $cama['idCama'];

                echo "<h3>Cama " . $cama['numero'] . "</h3>";

                echo "<p>Tipo: " . $cama['tipo'] . "</p>";

                echo "<p>Características: " . htmlspecialchars($cama['caracteristicas']) . "</p>";

                // opção de reservar uma cama
                if ($tipo == "Cama") {

                    echo "<a class='botao' href='reservar.php?idQuarto=$idQuarto&idCama=$idCama&dataInicio=$dataInicio&dataFim=$dataFim&tipo=$tipo'>
                            Reservar cama
                          </a>";
                }

                echo "<hr>";
            }

            // opção de reservar o quarto inteiro
            if ($tipo == "Quarto") {

                if ($quantidade == $quarto['capacidade']) {

                    echo "<a class='botao' href='reservar.php?idQuarto=$idQuarto&dataInicio=$dataInicio&dataFim=$dataFim&tipo=$tipo'>
                            Reservar quarto inteiro
                          </a>";

                } else {

                    echo "<p>O quarto inteiro não está disponível.</p>";
                }
            }

            mysqli_close($con);
        ?>

        <br>

        <a href="disponibilidade.php">Voltar</a>

    </main>

</body>
</html>