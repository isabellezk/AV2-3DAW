<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";

    $sql = "SELECT * FROM cama ORDER BY idQuarto, numero";
    $resultado = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listar Camas</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

    <main>
        <h2>Listar Camas</h2>

        <table border="1">
            <tr>
                <th>ID da cama</th>
                <th>ID do quarto</th>
                <th>Número</th>
                <th>Tipo</th>
                <th>Características</th>
                <th>Status</th>
            </tr>

            <?php
                // percorrendo as camas cadastradas
                while ($linha = mysqli_fetch_assoc($resultado)) {

                    echo "<tr>";
                    echo "<td>" . $linha['idCama'] . "</td>";
                    echo "<td>" . $linha['idQuarto'] . "</td>";
                    echo "<td>" . $linha['numero'] . "</td>";
                    echo "<td>" . $linha['tipo'] . "</td>";
                    echo "<td>" . htmlspecialchars($linha['caracteristicas']) . "</td>";
                    echo "<td>" . $linha['status'] . "</td>";
                    echo "</tr>";
                }

                mysqli_close($con);
            ?>

        </table>

        <br>

        <a href="gerenciarCamas.php">Voltar</a>
    </main>

</body>
</html>