<?php
    include "../includes/verificaCliente.php";
    include "../includes/conexao.php";

    //definindo horarip
    date_default_timezone_set("America/Sao_Paulo");

    // recebendo os dados
    $dataInicio = mysqli_real_escape_string($con, $_GET['dataInicio']);
    $dataFim = mysqli_real_escape_string($con, $_GET['dataFim']);
    $tipo = $_GET['tipo'];

    // verificando se as datas são válidas
    if ($dataInicio < date("Y-m-d") || $dataFim <= $dataInicio) {

        echo "Período inválido!";
        echo "<br><a href='disponibilidade.php'>Voltar</a>";
        exit;
    }

    // verificando o tipo de reserva
    if ($tipo != "Cama" && $tipo != "Quarto") {

        echo "Tipo de reserva inválido!";
        exit;
    }

    // buscando os quartos ativos
    $sql = "SELECT * FROM quarto WHERE status = 'Ativo'
            ORDER BY numero";

    $resultado = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quartos Disponíveis</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include "../includes/menuCliente.php"; ?>

    <main>
        <h2>Quartos Disponíveis</h2>

        <?php
            $encontrou = 0;

            // percorrendo os quartos cadastrados
            while ($linha = mysqli_fetch_assoc($resultado)) {

                $idQuarto = $linha['idQuarto'];
                $capacidade = $linha['capacidade'];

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
                             )";

                $resultadoCamas = mysqli_query($con, $sqlCamas);

                $quantidade = mysqli_num_rows($resultadoCamas);

                // verificando a disponibilidade
                if (($tipo == "Cama" && $quantidade > 0) ||
                    ($tipo == "Quarto" && $quantidade == $capacidade)) {

                    $encontrou = 1;

                    echo "<h3>Quarto " . $linha['numero'] . "</h3>";
                    echo "<p>Capacidade: " . $capacidade . " camas</p>";
                    echo "<p>Banheiro: " . $linha['banheiro'] . "</p>";
                    echo "<p>Descrição: " . htmlspecialchars($linha['descricao']) . "</p>";
                    echo "<p>Camas disponíveis: " . $quantidade . "</p>";
                    echo "<p>Diária por cama: R$ " . $linha['valorDiaria'] . "</p>";

                    echo "<a href='detalhesQuarto.php?idQuarto=$idQuarto&dataInicio=$dataInicio&dataFim=$dataFim&tipo=$tipo'>
                            Ver detalhes
                          </a>";

                    echo "<hr>";
                }
            }

            // verificando se encontrou algum quarto
            if ($encontrou == 0) {

                echo "<p>Nenhum quarto disponível para esse período.</p>";
            }

            mysqli_close($con);
        ?>

        <a href="disponibilidade.php">Voltar</a>
    </main>

</body>
</html>