<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Camas</title>
</head>
<body>
    <h1>Lista de Camas</h1>
    <br>

    <?php
        require_once("../includes/conexao.php");

        $sql = "SELECT id, idQuarto, statuss FROM camas";

        $resultado = mysqli_query($con, $sql);

        if (!$resultado) {
            die("Erro ao consultar camas: " . mysqli_error($con));
        }
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>ID Quarto</th>
            <th>Status</th>
        </tr>

        <?php
            while ($linha = mysqli_fetch_assoc($resultado)) {

                echo "<tr>
                        <td>" . htmlspecialchars($linha['id']) . "</td>
                        <td>" . htmlspecialchars($linha['idCama']) . "</td>
                        <td>" . htmlspecialchars($linha['statuss']) . "</td>
                      </tr>";
            }

            mysqli_free_result($resultado);
        ?>
    </table>
    <br><br><br>
</body>
</html>