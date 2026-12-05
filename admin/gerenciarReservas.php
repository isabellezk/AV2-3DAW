<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";

    // buscando todas as reservas e os dados dos clientes
    $sql = "SELECT reserva.*, usuario.nome, usuario.email
            FROM reserva, usuario
            WHERE reserva.idUsuario = usuario.idUsuario
            ORDER BY reserva.idReserva DESC";

    $resultado = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Reservas</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

    <?php include "../includes/menuAdmin.php"; ?>

    <main>

        <h2>Gerenciar Reservas</h2>

        <?php

            if (mysqli_num_rows($resultado) == 0) {
                echo "<p>Nenhuma reserva cadastrada.</p>";
            }

        ?>

        <div style="overflow-x: auto;">

            <table border="1">

                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Email</th>
                    <th>Tipo</th>
                    <th>Quarto e camas</th>
                    <th>Entrada</th>
                    <th>Saída</th>
                    <th>Valor total</th>
                    <th>Status</th>
                    <th>Pagamento</th>
                </tr>

                <?php

                    while ($linha = mysqli_fetch_assoc($resultado)) {

                        $idReserva = $linha['idReserva'];

                        echo "<tr>";

                        echo "<td>" . $idReserva . "</td>";

                        echo "<td>" . htmlspecialchars($linha['nome']) . "</td>";

                        echo "<td>" . htmlspecialchars($linha['email']) . "</td>";

                        echo "<td>" . $linha['tipo'] . "</td>";

                        // buscando o quarto e as camas da reserva
                        $sqlCamas = "SELECT quarto.numero AS numeroQuarto,
                                            cama.numero AS numeroCama
                                     FROM quarto, cama, reserva_cama
                                     WHERE quarto.idQuarto = cama.idQuarto
                                     AND cama.idCama = reserva_cama.idCama
                                     AND reserva_cama.idReserva = $idReserva
                                     ORDER BY cama.numero";

                        $resultadoCamas = mysqli_query($con, $sqlCamas);

                        echo "<td>";

                        while ($cama = mysqli_fetch_assoc($resultadoCamas)) {

                            echo "Quarto " . $cama['numeroQuarto'] .
                                 " - Cama " . $cama['numeroCama'] . "<br>";
                        }

                        echo "</td>";

                        echo "<td>" .
                             date("d/m/Y", strtotime($linha['dataInicio'])) .
                             "</td>";

                        echo "<td>" .
                             date("d/m/Y", strtotime($linha['dataFim'])) .
                             "</td>";

                        echo "<td>R$ " .
                             number_format($linha['valorTotal'], 2, ",", ".") .
                             "</td>";

                        echo "<td>" . $linha['status'] . "</td>";

                        echo "<td>" . $linha['pagamento'] . "</td>";

                        echo "</tr>";
                    }

                    mysqli_close($con);
                ?>

            </table>

        </div>

        <br>

        <a href="telaAdmin.php">Voltar</a>

    </main>

</body>
</html>