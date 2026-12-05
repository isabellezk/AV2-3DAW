<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $id = (int) $_POST['id'];

        // verificando se a cama existe
        $sql = "SELECT * FROM cama WHERE idCama = $id";
        $resultado = mysqli_query($con, $sql);

        if (mysqli_num_rows($resultado) == 0) {

            echo json_encode("Cama não encontrada!");
            exit;
        }

        // verificando se a cama possui reservas
        $sql = "SELECT * FROM reserva_cama WHERE idCama = $id";
        $resultado = mysqli_query($con, $sql);

        if (mysqli_num_rows($resultado) > 0) {

            echo json_encode("Não é possível excluir uma cama que possui reservas!");
            exit;
        }

        // excluindo a cama
        $sql = "DELETE FROM cama WHERE idCama = $id";

        // executa o comando no banco
        $resultado = mysqli_query($con, $sql);

        if ($resultado) {
            $resp = "Cama excluída com sucesso!";
        } else {
            $resp = "Erro ao excluir cama!";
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
    <title>Excluir Cama</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <script>
        function ExcluirCama() {

            let id = document.getElementById("id").value;

            // verificando se o id é válido
            if (id === "" || Number(id) <= 0) {

                alert("Informe um ID válido!");
                return;
            }

            // confirmando a exclusão
            if (!confirm("Deseja realmente excluir esta cama?")) {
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
            xmlhttp.open("POST", "excluirCama.php", true);

            xmlhttp.setRequestHeader(
                "Content-type", "application/x-www-form-urlencoded"
            );

            xmlhttp.send("id=" + encodeURIComponent(id));
        }
    </script>

    <main>
        <h2>Excluir Cama</h2>

        <form action="" method="POST">
            Digite o ID da cama: <input type="number" id="id" min="1" required>
            <br>

            <input type="button" value="Excluir Cama" onclick="ExcluirCama()">
        </form>

        <p id="msg"></p>

        <a href="listarCama.php">Consultar camas</a>
        <br>
        <a href="gerenciarCamas.php">Voltar</a>
    </main>

</body>
</html>