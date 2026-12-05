<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";

    // consultando os quartos cadastrados
    $sql = "SELECT * FROM quarto ORDER BY numero";
    $resultado = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listar Quartos</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <main>
        <h2>Listar Quartos</h2>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Número</th>
                <th>Capacidade</th>
                <th>Banheiro</th>
                <th>Descrição</th>
                <th>Valor da diária</th>
                <th>Status</th>
            </tr>

            <?php
                // percorrendo os quartos cadastrados
                while ($linha = mysqli_fetch_assoc($resultado)) {

                    echo "<tr>";
                    echo "<td>" . $linha['idQuarto'] . "</td>";
                    echo "<td>" . $linha['numero'] . "</td>";
                    echo "<td>" . $linha['capacidade'] . "</td>";
                    echo "<td>" . $linha['banheiro'] . "</td>";
                    echo "<td>" . htmlspecialchars($linha['descricao']) . "</td>";
                    echo "<td>R$ " . $linha['valorDiaria'] . "</td>";
                    echo "<td>" . $linha['status'] . "</td>";
                    echo "</tr>";
                }

                mysqli_close($con);
            ?>

        </table>

        <br>

        <a href="gerenciarQuartos.php">Voltar</a>
    </main>

</body>
</html>