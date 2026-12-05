<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $id = (int) $_POST['id'];

        // verificando se o quarto existe
        $sql = "SELECT * FROM quarto WHERE idQuarto = $id";
        $resultado = mysqli_query($con, $sql);

        if (mysqli_num_rows($resultado) == 0) {

            echo json_encode("Quarto não encontrado!");
            exit;
        }

        // verificando se o quarto possui camas
        $sql = "SELECT * FROM cama WHERE idQuarto = $id";
        $resultado = mysqli_query($con, $sql);

        if (mysqli_num_rows($resultado) > 0) {

            echo json_encode("Não é possível excluir um quarto que possui camas!");
            exit;
        }

        // excluindo o quarto
        $sql = "DELETE FROM quarto WHERE idQuarto = $id";

        // executa o comando no banco
        $resultado = mysqli_query($con, $sql);

        if ($resultado) {
            $resp = "Quarto excluído com sucesso!";
        } else {
            $resp = "Erro ao excluir quarto!";
        }

        // enviando a resposta em formato JSON
        echo json_encode($resp);

        mysqli_close($con);

        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Excluir Quarto</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <script>
        function ExcluirQuarto() {

            let id = document.getElementById("id").value;

            // verificando se o id é válido
            if (id === "" || Number(id) <= 0) {

                alert("Informe um ID válido!");
                return;
            }

            // confirmando a exclusão
            if (!confirm("Deseja realmente excluir este quarto?")) {
                return;
            }

            // criando requisicao
            let xmlhttp = new XMLHttpRequest();

            // recebe a resposta enviada pelo PHP
            xmlhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                    let resp = JSON.parse(this.responseText);
                    document.getElementById("msg").textContent = resp;

                } else if (this.readyState == 4) {

                    document.getElementById("msg").textContent = "Erro na requisição.";
                }
            };

            // envia os dados para o próprio arquivo
            xmlhttp.open("POST", "excluirQuarto.php", true);

            xmlhttp.setRequestHeader(
                "Content-type", "application/x-www-form-urlencoded"
            );

            xmlhttp.send("id=" + encodeURIComponent(id));
        }
    </script>

    <main>
        <h2>Excluir Quarto</h2>

        <form action="" method="POST">
            Digite o ID do quarto: <input type="number" id="id" min="1" required>
            <br>

            <input type="button" value="Excluir Quarto" onclick="ExcluirQuarto()">
        </form>

        <p id="msg"></p>

        <a href="listarQuarto.php">Consultar quartos</a>
        <br>
        <a href="gerenciarQuartos.php">Voltar</a>
    </main>

</body>
</html>