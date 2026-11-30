<?php
    $id = "";
    $idQuarto = "";
    $statuss = "";

    if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {

        require_once("../includes/conexao.php");

        $id = trim($_GET['id']);

        $sql = "SELECT * FROM camas WHERE id = ?";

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
    <title>Alterar Cama</title>
</head>
<body>
    <script>
        function AlterarCama() {

            let id = document.getElementById("id").value;
            let idQuarto = document.getElementById("idQuarto").value;
            let statuss = document.getElementById("statuss").value;

            if (id === "" || idQuarto === "" || statuss === "") {
                alert("Todos os campos são obrigatórios.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao alterar cama.";
                }
            };

            xmlhttp.open("POST", "http://localhost/DAW/AV1_DB/usuarios/alterarCamaFinal.php", true);

            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            xmlhttp.send(
                "id=" + encodeURIComponent(id) +
                "&idQuarto=" + encodeURIComponent(idQuarto) +
                "&statuss=" + encodeURIComponent(statuss)
            );
        }
    </script>

    <h1>Alterar Cama</h1>

    <form action="alterarUsuarioFinal.php" method="POST">
        ID: <input type="number" name="id" id="id"
               value="<?php echo htmlspecialchars($id); ?>" readonly>
        <br>

        ID Quarto: <input type="number" name="idQuarto" id="idQuarto"
               value="<?php echo htmlspecialchars($idQuarto); ?>">
        <br>

        Status: <input type="text" name="statuss" id="statuss"
               value="<?php echo htmlspecialchars($statuss); ?>">
        <br>

        <input type="button" value="Confirmar alteracao" onclick="AlterarCama()">
    </form>

    <p id="msg"></p>
</body>
</html>