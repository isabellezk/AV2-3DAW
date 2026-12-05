<?php
    include "../includes/verificaCliente.php";
    include "../includes/conexao.php";

    date_default_timezone_set("America/Sao_Paulo");

    $idUsuario = $_SESSION['idUsuario'];

    // buscando somente as reservas do cliente conectado
    $sql = "SELECT * FROM reserva
            WHERE idUsuario = $idUsuario
            ORDER BY idReserva DESC";

    $resultado = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Reservas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include "../includes/menuCliente.php"; ?>

    <main class="conteudo">

        <h2>Minhas Reservas</h2>

        <?php

            if (mysqli_num_rows($resultado) == 0) {

                echo "<p>Você ainda não possui reservas.</p>";
            }

            // percorrendo as reservas do cliente
            while ($linha = mysqli_fetch_assoc($resultado)) {

                $idReserva = $linha['idReserva'];

                echo "<div class='reserva'>";

                echo "<h3>Reserva nº " . $idReserva . "</h3>";

                echo "<p>Tipo: " . $linha['tipo'] . "</p>";

                // buscando o quarto e as camas da reserva
                $sqlCamas = "SELECT quarto.numero AS numeroQuarto,
                                    cama.numero AS numeroCama,
                                    cama.tipo AS tipoCama
                             FROM quarto, cama, reserva_cama
                             WHERE quarto.idQuarto = cama.idQuarto
                             AND cama.idCama = reserva_cama.idCama
                             AND reserva_cama.idReserva = $idReserva
                             ORDER BY cama.numero";

                $resultadoCamas = mysqli_query($con, $sqlCamas);

                while ($cama = mysqli_fetch_assoc($resultadoCamas)) {

                    echo "<p>Quarto " . $cama['numeroQuarto'] .
                         " - Cama " . $cama['numeroCama'] .
                         " (" . $cama['tipoCama'] . ")</p>";
                }

                echo "<p>Entrada: " .
                     date("d/m/Y", strtotime($linha['dataInicio'])) .
                     " às 12h</p>";

                echo "<p>Saída: " .
                     date("d/m/Y", strtotime($linha['dataFim'])) .
                     " às 12h</p>";

                echo "<p>Valor total: R$ " .
                     number_format($linha['valorTotal'], 2, ",", ".") .
                     "</p>";

                echo "<p>Status: " . $linha['status'] . "</p>";

                echo "<p>Pagamento: " . $linha['pagamento'] . "</p>";

                // calculando a data limite para cancelamento
                $limite = date("Y-m-d",
                          strtotime($linha['dataInicio'] . " -3 days"));

                // verificando se a reserva pode ser cancelada
                if ($linha['status'] == "Confirmada" &&
                    date("Y-m-d") <= $limite) {

                    echo "<a class='botao cancelar'
                             href='cancelarReserva.php?idReserva=$idReserva'>
                             Cancelar reserva
                          </a>";

                } else if ($linha['status'] == "Confirmada") {

                    echo "<p>Prazo de cancelamento encerrado.</p>";
                }

                echo "</div>";
            }

            mysqli_close($con);
        ?>

        <a href="disponibilidade.php">Consultar disponibilidade</a>

    </main>

</body>
</html>