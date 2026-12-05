<?php
    include "../includes/verificaCliente.php";
    include "../includes/conexao.php";

    date_default_timezone_set("America/Sao_Paulo");

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $idReserva = (int) $_POST['idReserva'];
        $idUsuario = $_SESSION['idUsuario'];

        // calculando a primeira data de entrada permitida
        $dataLimite = date("Y-m-d", strtotime("+3 days"));

        // cancelando somente se a reserva pertencer ao cliente
        // e estiver dentro do prazo permitido
        $sql = "UPDATE reserva
                SET status = 'Cancelada',
                    pagamento = 'Estornado'
                WHERE idReserva = $idReserva
                AND idUsuario = $idUsuario
                AND status = 'Confirmada'
                AND dataInicio >= '$dataLimite'";

        $resultado = mysqli_query($con, $sql);

        if ($resultado && mysqli_affected_rows($con) > 0) {

            $resp = "Reserva cancelada com sucesso!";

        } else {

            $resp = "Não foi possível cancelar a reserva. Verifique o prazo!";
        }

        echo json_encode($resp);

        mysqli_close($con);
        exit;
    }

    $idReserva = (int) $_GET['idReserva'];
    $idUsuario = $_SESSION['idUsuario'];

    // buscando a reserva do cliente
    $sql = "SELECT * FROM reserva
            WHERE idReserva = $idReserva
            AND idUsuario = $idUsuario
            AND status = 'Confirmada'";

    $resultado = mysqli_query($con, $sql);

    if (mysqli_num_rows($resultado) == 0) {

        echo "Reserva não encontrada!";
        exit;
    }

    $reserva = mysqli_fetch_assoc($resultado);

    // verificando o prazo
    $limite = date("Y-m-d",
              strtotime($reserva['dataInicio'] . " -3 days"));

    if (date("Y-m-d") > $limite) {

        echo "Prazo de cancelamento encerrado!";
        echo "<br><a href='minhasReservas.php'>Voltar</a>";
        exit;
    }

    mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cancelar Reserva</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <script>

        function CancelarReserva() {

            let idReserva = document.getElementById("idReserva").value;

            if (!confirm("Tem certeza que deseja cancelar a reserva?")) {
                return;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                    let resp = JSON.parse(this.responseText);

                    document.getElementById("msg").textContent = resp;

                    if (resp == "Reserva cancelada com sucesso!") {

                        alert(resp);

                        window.location.href = "minhasReservas.php";
                    }

                } else if (this.readyState == 4) {

                    document.getElementById("msg").textContent = "Erro na requisição.";
                }
            };

            xmlhttp.open("POST", "cancelarReserva.php", true);

            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            xmlhttp.send("idReserva=" + encodeURIComponent(idReserva));
        }

    </script>

    <?php include "../includes/menuCliente.php"; ?>

    <main>

        <h2>Cancelar Reserva</h2>

        <p>Reserva nº <?php echo $idReserva; ?></p>

        <p>Entrada: <?php echo date("d/m/Y", strtotime($reserva['dataInicio'])); ?></p>

        <p>Valor: R$ <?php echo number_format($reserva['valorTotal'], 2, ",", "."); ?></p>

        <p>Ao cancelar a reserva, o pagamento será estornado de forma simulada.</p>

        <form action="" method="POST">

            <input type="hidden" id="idReserva" value="<?php echo $idReserva; ?>">

            <input type="button" class="cancelar" value="Confirmar cancelamento" onclick="CancelarReserva()">

        </form>

        <p id="msg"></p>

        <a href="minhasReservas.php">Voltar</a>

    </main>

</body>
</html>