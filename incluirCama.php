<?php
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        require_once("../includes/conexao.php");

        $id = $_GET['id'];
        $idQuarto = $_GET['idQuarto'];
        $statuss = $_GET['status'];

        $sql = "INSERT INTO camas (id, idQuarto, statuss) VALUES (?, ?, ?)";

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
    <title>Incluir Cama</title>
</head>
<body>

    <script>
        function IncluirCama() {
            let id = document.getElementById("id").value;
            let idQuarto = document.getElementById("idQuarto").value;
            let status = document.getElementById("status").value;

            if (id === "" || idQuarto === "" || status === "") {
                alert("Todos os campos são obrigatórios.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao incluir cama.";
                }
            };

            xmlhttp.open("GET", "http://localhost/DAW/AV2/incluirCama.php", true);

            xmlhttp.send(
                "id=" + encodeURIComponent(id) +
                "&idQuarto=" + encodeURIComponent(idQuarto) +
                "&status=" + encodeURIComponent(status)
            );
        }
    </script>

    <h1>Incluir Cama</h1>

    <form action="" method="POST">
        ID: <input type="number" id="id" name="id" required>
        <br><br>

        ID quarto: <input type="number" id="idQuarto" name="idQuarto" required>
        <br><br>

        Status: <input type="text" id="status" name="status" required>
        <br><br>

        <input type="button" value="Incluir Cama" onclick="IncluirCama()">
    </form>

    <p id="msg"></p>
    
</body>
</html>
