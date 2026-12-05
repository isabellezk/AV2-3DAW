<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";

    // recebendo o id da cama
    $id = (int) $_GET['id'];

    // buscando a cama
    $sql = "SELECT * FROM cama WHERE idCama = $id";
    $resultado = mysqli_query($con, $sql);

    // verificando se a cama existe
    if (mysqli_num_rows($resultado) == 0) {

        echo "Cama não encontrada!";
        echo "<br><a href='pedeCama.html'>Voltar</a>";
        exit;
    }

    // armazenando os dados da cama
    $linha = mysqli_fetch_assoc($resultado);

    mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Alterar Cama</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <script>
        function AlterarCama() {

            let id = document.getElementById("id").value;
            let numero = document.getElementById("numero").value;
            let tipo = document.getElementById("tipo").value;
            let caracteristicas = document.getElementById("caracteristicas").value;
            let status = document.getElementById("status").value;

            // validação dos campos obrigatórios
            if (numero === "" || Number(numero) <= 0) {

                alert("Preencha os campos corretamente!");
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

            // envia os dados para alterarCamaFinal.php
            xmlhttp.open("POST", "alterarCamaFinal.php", true);

            xmlhttp.setRequestHeader(
                "Content-type", "application/x-www-form-urlencoded"
            );

            // envia os valores preenchidos
            xmlhttp.send(
                "id=" + encodeURIComponent(id) +
                "&numero=" + encodeURIComponent(numero) +
                "&tipo=" + encodeURIComponent(tipo) +
                "&caracteristicas=" + encodeURIComponent(caracteristicas) +
                "&status=" + encodeURIComponent(status)
            );
        }
    </script>

    <main>
        <h2>Alterar Cama</h2>

        <form action="" method="POST">

            ID da cama:
            <input type="number" id="id" value="<?php echo $linha['idCama']; ?>" readonly>
            <br>

            ID do quarto:
            <input type="number" id="idQuarto" value="<?php echo $linha['idQuarto']; ?>" readonly>
            <br>

            Número da cama:
            <input type="number" id="numero" min="1" value="<?php echo $linha['numero']; ?>" required>
            <br>

            Tipo:
            <select id="tipo">
                <option value="Individual"
                    <?php if ($linha['tipo'] == "Individual") echo "selected"; ?>>
                    Individual
                </option>

                <option value="Beliche superior"
                    <?php if ($linha['tipo'] == "Beliche superior") echo "selected"; ?>>
                    Beliche superior
                </option>

                <option value="Beliche inferior"
                    <?php if ($linha['tipo'] == "Beliche inferior") echo "selected"; ?>>
                    Beliche inferior
                </option>
            </select>
            <br>

            Características:
            <input type="text" id="caracteristicas" maxlength="255"
                value="<?php echo htmlspecialchars($linha['caracteristicas']); ?>">
            <br>

            Status:
            <select id="status">
                <option value="Ativa"
                    <?php if ($linha['status'] == "Ativa") echo "selected"; ?>>
                    Ativa
                </option>

                <option value="Inativa"
                    <?php if ($linha['status'] == "Inativa") echo "selected"; ?>>
                    Inativa
                </option>
            </select>
            <br>

            <input type="button" value="Alterar Cama" onclick="AlterarCama()">

        </form>

        <p id="msg"></p>

        <a href="pedeCama.html">Voltar</a>
    </main>

</body>
</html>