<?php
    include "../includes/verificaCliente.php";
    include "../includes/conexao.php";

    date_default_timezone_set("America/Sao_Paulo");

    // recebendo os dados da reserva
    $idQuarto = (int) $_GET['idQuarto'];
    $dataInicio = mysqli_real_escape_string($con, $_GET['dataInicio']);
    $dataFim = mysqli_real_escape_string($con, $_GET['dataFim']);
    $tipo = $_GET['tipo'];

    $idCama = 0;

    if (isset($_GET['idCama'])) {
        $idCama = (int) $_GET['idCama'];
    }

    // validando os dados
    if ($dataInicio < date("Y-m-d") ||
        $dataFim <= $dataInicio ||
        ($tipo != "Cama" && $tipo != "Quarto")) {

        echo "Dados inválidos!";
        exit;
    }

    // buscando o quarto
    $sql = "SELECT * FROM quarto
            WHERE idQuarto = $idQuarto
            AND status = 'Ativo'";

    $resultado = mysqli_query($con, $sql);

    if (mysqli_num_rows($resultado) == 0) {
        echo "Quarto não encontrado!";
        exit;
    }

    $quarto = mysqli_fetch_assoc($resultado);

    // buscando as camas disponíveis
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
                 )";

    // se for uma cama, busca somente a cama escolhida
    if ($tipo == "Cama") {
        $sqlCamas .= " AND idCama = $idCama";
    }

    $resultadoCamas = mysqli_query($con, $sqlCamas);
    $quantidade = mysqli_num_rows($resultadoCamas);

    // verificando a disponibilidade
    if (($tipo == "Cama" && $quantidade != 1) ||
        ($tipo == "Quarto" && $quantidade != $quarto['capacidade'])) {

        echo "Reserva indisponível!";
        exit;
    }

    // calculando a quantidade de diárias
    $diarias = (strtotime($dataFim) - strtotime($dataInicio)) / 86400;

    // calculando o valor total
    $valorTotal = $diarias * $quarto['valorDiaria'] * $quantidade;

    if ($tipo == "Cama") {
        $cama = mysqli_fetch_assoc($resultadoCamas);
    }

    mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resumo da Reserva</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include "../includes/menuCliente.php"; ?>

    <main>

        <h2>Resumo da Reserva</h2>

        <p>Quarto: <?php echo $quarto['numero']; ?></p>

        <p>Tipo de reserva: <?php echo $tipo; ?></p>

        <?php
            if ($tipo == "Cama") {
                echo "<p>Cama: " . $cama['numero'] . "</p>";
                echo "<p>Tipo da cama: " . $cama['tipo'] . "</p>";
            }
        ?>

        <p>Entrada: <?php echo date("d/m/Y", strtotime($dataInicio)); ?> às 12h</p>

        <p>Saída: <?php echo date("d/m/Y", strtotime($dataFim)); ?> às 12h</p>

        <p>Quantidade de diárias: <?php echo $diarias; ?></p>

        <p>Quantidade de camas: <?php echo $quantidade; ?></p>

        <p>Valor da diária por cama: R$ <?php echo $quarto['valorDiaria']; ?></p>

        <h3>Valor total: R$ <?php echo number_format($valorTotal, 2, ",", "."); ?></h3>

        <form action="pagamento.php" method="GET">

            <input type="hidden" name="idQuarto" value="<?php echo $idQuarto; ?>">

            <input type="hidden" name="idCama" value="<?php echo $idCama; ?>">

            <input type="hidden" name="dataInicio" value="<?php echo htmlspecialchars($dataInicio); ?>">

            <input type="hidden" name="dataFim" value="<?php echo htmlspecialchars($dataFim); ?>">

            <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">

            <input type="submit" value="Prosseguir para pagamento">

        </form>

        <a href="disponibilidade.php">Voltar</a>

    </main>

</body>
</html>