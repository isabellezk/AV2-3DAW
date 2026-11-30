<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        require_once("../includes/conexao.php");

        $id = trim($_POST['id']);

        $sql = "DELETE FROM camas WHERE id = ?";

        $result = $conn->query($sql);

        $resp = json_encode($result);

        echo $resp;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Cama</title>
</head>
<body>

    <script>
        function ExcluirCama() {
            let id = document.getElementById("id").value;

            if (id === "") {
                alert("O campo ID é obrigatório.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao excluir cama.";
                }
            };

            xmlhttp.open("POST", "http://localhost/DAW/AV2/excluirCama.php", true);

            xmlhttp.send("id=" + encodeURIComponent(id));
        }
    </script>

    <h1>Excluir Cama</h1>

    <form action="" method="POST">
        Digite o ID da cama para exclusão:
        <input type="number" name="id" id="id" required>
        <br><br>

        <input type="button" value="Excluir Cama" onclick="ExcluirCama()">
    </form>

    <p id="msg"></p>

</body>
</html>
