<?php
    include "../includes/verificaCliente.php";
    include "../includes/conexao.php";

    date_default_timezone_set("America/Sao_Paulo");

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        // recebendo os dados
        $idUsuario = $_SESSION['idUsuario'];
        $idQuarto = (int) $_POST['idQuarto'];
        $idCama = (int) $_POST['idCama'];

        $dataInicio = mysqli_real_escape_string($con, $_POST['dataInicio']);
        $dataFim = mysqli_real_escape_string($con, $_POST['dataFim']);
        $tipo = $_POST['tipo'];

        // validando as datas e o tipo
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataInicio) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataFim) ||
            strtotime($dataInicio) == false ||
            strtotime($dataFim) == false ||
            date("Y-m-d", strtotime($dataInicio)) != $dataInicio ||
            date("Y-m-d", strtotime($dataFim)) != $dataFim ||
            $dataInicio < date("Y-m-d") ||
            $dataFim <= $dataInicio ||
            ($tipo != "Cama" && $tipo != "Quarto")) {

            echo json_encode("Dados inválidos!");
            exit;
        }

        // iniciando uma transação
        mysqli_begin_transaction($con);

        try {

            // buscando e bloqueando o quarto durante a reserva
            $sql = "SELECT * FROM quarto
                    WHERE idQuarto = $idQuarto
                    AND status = 'Ativo'
                    FOR UPDATE";

            $resultado = mysqli_query($con, $sql);

            if (mysqli_num_rows($resultado) == 0) {

                mysqli_rollback($con);
                echo json_encode("Quarto não encontrado!");
                exit;
            }

            $quarto = mysqli_fetch_assoc($resultado);

            // verificando novamente as camas disponíveis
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

            if ($tipo == "Cama") {
                $sqlCamas .= " AND idCama = $idCama";
            }

            $resultadoCamas = mysqli_query($con, $sqlCamas);
            $quantidade = mysqli_num_rows($resultadoCamas);

            // verificando se a reserva continua disponível
            if (($tipo == "Cama" && $quantidade != 1) ||
                ($tipo == "Quarto" && $quantidade != $quarto['capacidade'])) {

                mysqli_rollback($con);
                echo json_encode("A reserva não está mais disponível!");
                exit;
            }

            // calculando o valor da reserva
            $diarias = (strtotime($dataFim) - strtotime($dataInicio)) / 86400;

            $valorTotal = $diarias * $quarto['valorDiaria'] * $quantidade;

            // registrando a reserva com pagamento aprovado
            $sqlReserva = "INSERT INTO reserva
                           (idUsuario, dataInicio, dataFim, tipo,
                            valorTotal, status, pagamento)
                           VALUES
                           ($idUsuario, '$dataInicio', '$dataFim', '$tipo',
                            $valorTotal, 'Confirmada', 'Aprovado')";

            $resultadoReserva = mysqli_query($con, $sqlReserva);

            if (!$resultadoReserva) {

                mysqli_rollback($con);
                echo json_encode("Erro ao realizar a reserva!");
                exit;
            }

            // recuperando o id da reserva criada
            $idReserva = mysqli_insert_id($con);

            $sucesso = 1;

            // relacionando as camas com a reserva
            while ($cama = mysqli_fetch_assoc($resultadoCamas)) {

                $idCamaReserva = $cama['idCama'];

                $sqlRelacao = "INSERT INTO reserva_cama
                               (idReserva, idCama)
                               VALUES ($idReserva, $idCamaReserva)";

                $resultadoRelacao = mysqli_query($con, $sqlRelacao);

                if (!$resultadoRelacao) {
                    $sucesso = 0;
                    break;
                }
            }

            // confirmando ou desfazendo as alterações
            if ($sucesso == 1) {

                mysqli_commit($con);
                $resp = "Pagamento aprovado! Reserva realizada com sucesso!";

            } else {

                mysqli_rollback($con);
                $resp = "Erro ao registrar as camas da reserva!";
            }

        } catch (Exception $erro) {

            mysqli_rollback($con);
            $resp = "Erro ao realizar a reserva!";
        }

        echo json_encode($resp);

        mysqli_close($con);
        exit;
    }

    // recebendo os dados da página anterior
    $idQuarto = (int) $_GET['idQuarto'];
    $idCama = (int) $_GET['idCama'];
    $dataInicio = $_GET['dataInicio'];
    $dataFim = $_GET['dataFim'];
    $tipo = $_GET['tipo'];

    mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pagamento</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <script>

        function Pagar() {

            let idQuarto = document.getElementById("idQuarto").value;
            let idCama = document.getElementById("idCama").value;
            let dataInicio = document.getElementById("dataInicio").value;
            let dataFim = document.getElementById("dataFim").value;
            let tipo = document.getElementById("tipo").value;

            // confirmando o pagamento
            if (!confirm("Deseja confirmar o pagamento?")) {
                return;
            }

            document.getElementById("btnPagar").disabled = true;

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                    let resp = JSON.parse(this.responseText);

                    document.getElementById("msg").textContent = resp;

                    if (resp == "Pagamento aprovado! Reserva realizada com sucesso!") {

                        alert(resp);

                        window.location.href = "minhasReservas.php";

                    } else {

                        document.getElementById("btnPagar").disabled = false;
                    }

                } else if (this.readyState == 4) {

                    document.getElementById("msg").textContent = "Erro na requisição.";

                    document.getElementById("btnPagar").disabled = false;
                }
            };

            xmlhttp.open("POST", "pagamento.php", true);

            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            xmlhttp.send(
                "idQuarto=" + encodeURIComponent(idQuarto) +
                "&idCama=" + encodeURIComponent(idCama) +
                "&dataInicio=" + encodeURIComponent(dataInicio) +
                "&dataFim=" + encodeURIComponent(dataFim) +
                "&tipo=" + encodeURIComponent(tipo)
            );
        }

    </script>

    <?php include "../includes/menuCliente.php"; ?>

    <main>

        <h2>Pagamento</h2>

        <p>Forma de pagamento: Cartão de crédito</p>

        <p>Este pagamento é uma simulação para fins acadêmicos.</p>

        <form action="" method="POST">

            <input type="hidden" id="idQuarto" value="<?php echo $idQuarto; ?>">

            <input type="hidden" id="idCama" value="<?php echo $idCama; ?>">

            <input type="hidden" id="dataInicio" value="<?php echo htmlspecialchars($dataInicio); ?>">

            <input type="hidden" id="dataFim" value="<?php echo htmlspecialchars($dataFim); ?>">

            <input type="hidden" id="tipo" value="<?php echo htmlspecialchars($tipo); ?>">

            <input type="button" id="btnPagar" value="Confirmar pagamento" onclick="Pagar()">

        </form>

        <p id="msg"></p>

        <a href="disponibilidade.php">Voltar</a>

    </main>

</body>
</html>