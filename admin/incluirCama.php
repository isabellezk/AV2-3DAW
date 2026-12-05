<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $idQuarto = (int) $_POST['idQuarto'];
        $numero = (int) $_POST['numero'];
        $tipo = $_POST['tipo'];
        $caracteristicas = mysqli_real_escape_string($con, $_POST['caracteristicas']);

        // verificando se os dados informados são válidos
        if ($idQuarto <= 0 || $numero <= 0 ||
            ($tipo != "Individual" && $tipo != "Beliche superior" &&
            $tipo != "Beliche inferior")) {

            echo json_encode("Dados inválidos!");
            exit;
        }

        // verificando se o quarto existe
        $sql = "SELECT * FROM quarto WHERE idQuarto = $idQuarto";
        $resultado = mysqli_query($con, $sql);

        if (mysqli_num_rows($resultado) == 0) {

            echo json_encode("Quarto não encontrado!");
            exit;
        }

        // recuperando a capacidade do quarto
        $linha = mysqli_fetch_assoc($resultado);
        $capacidade = $linha['capacidade'];

        // verificando a quantidade de camas cadastradas
        $sql = "SELECT * FROM cama WHERE idQuarto = $idQuarto";
        $resultado = mysqli_query($con, $sql);

        if (mysqli_num_rows($resultado) >= $capacidade) {

            echo json_encode("O quarto atingiu sua capacidade máxima!");
            exit;
        }

        // verificando se o número da cama já existe no quarto
        $sql = "SELECT * FROM cama
                WHERE idQuarto = $idQuarto AND numero = $numero";

        $resultado = mysqli_query($con, $sql);

        if (mysqli_num_rows($resultado) > 0) {

            echo json_encode("Já existe uma cama com esse número no quarto!");
            exit;
        }

        // cadastrando a cama
        $sql = "INSERT INTO cama
                (idQuarto, numero, tipo, caracteristicas)
                VALUES
                ($idQuarto, $numero, '$tipo', '$caracteristicas')";

        // executa o comando no banco
        $resultado = mysqli_query($con, $sql);

        if ($resultado) {
            $resp = "Cama cadastrada com sucesso!";
        } else {
            $resp = "Erro ao cadastrar cama!";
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
    <title>Incluir Cama</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <script>
        function IncluirCama() {
            let idQuarto = document.getElementById("idQuarto").value;
            let numero = document.getElementById("numero").value;
            let tipo = document.getElementById("tipo").value;
            let caracteristicas = document.getElementById("caracteristicas").value;

            // validação dos campos obrigatórios
            if (idQuarto === "" || numero === "" ||
                Number(idQuarto) <= 0 || Number(numero) <= 0) {

                alert("Preencha os campos corretamente!");
                return;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                    let resp = JSON.parse(this.responseText);
                    document.getElementById("msg").textContent = resp;

                } else if (this.readyState == 4) {

                    document.getElementById("msg").textContent = "Erro na requisição.";
                }
            };

            // envia os dados para o próprio arquivo
            xmlhttp.open("POST", "incluirCama.php", true);

            xmlhttp.setRequestHeader(
                "Content-type", "application/x-www-form-urlencoded"
            );

            // envia os valores preenchidos
            xmlhttp.send(
                "idQuarto=" + encodeURIComponent(idQuarto) +
                "&numero=" + encodeURIComponent(numero) +
                "&tipo=" + encodeURIComponent(tipo) +
                "&caracteristicas=" + encodeURIComponent(caracteristicas)
            );
        }
    </script>

    <main>
        <h2>Incluir Cama</h2>

        <form action="" method="POST">

            ID do quarto: <input type="number" id="idQuarto" min="1" required>
            <br>

            Número da cama: <input type="number" id="numero" min="1" required>
            <br>

            Tipo:
            <select id="tipo">
                <option value="Individual">Individual</option>
                <option value="Beliche superior">Beliche superior</option>
                <option value="Beliche inferior">Beliche inferior</option>
            </select>
            <br>

            Características: <input type="text" id="caracteristicas" maxlength="255">
            <br>

            <input type="button" value="Incluir Cama" onclick="IncluirCama()">

        </form>

        <p id="msg"></p>

        <a href="listarQuarto.php">Consultar quartos</a>
        <br>
        <a href="gerenciarCamas.php">Voltar</a>
    </main>

</body>
</html>