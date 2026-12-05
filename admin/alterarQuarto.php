<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";

    // recebendo o id do quarto
    $id = (int) $_GET['id'];

    // buscando o quarto
    $sql = "SELECT * FROM quarto WHERE idQuarto = $id";
    $resultado = mysqli_query($con, $sql);

    // verificando se o quarto existe
    if (mysqli_num_rows($resultado) == 0) {
        echo "Quarto não encontrado!";
        echo "<br><a href='pedeQuarto.html'>Voltar</a>";
        exit;
    }

    // armazenando os dados do quarto
    $linha = mysqli_fetch_assoc($resultado);

    mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Alterar Quarto</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <script>
        function AlterarQuarto() {

            let id = document.getElementById("id").value;
            let numero = document.getElementById("numero").value;
            let capacidade = document.getElementById("capacidade").value;
            let descricao = document.getElementById("descricao").value;
            let valorDiaria = document.getElementById("valorDiaria").value;
            let status = document.getElementById("status").value;

            // validação dos campos obrigatórios
            if (numero === "" || valorDiaria === "" ||
                Number(numero) <= 0 || Number(valorDiaria) <= 0) {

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

            // envia os dados para alterarQuartoFinal.php
            xmlhttp.open("POST", "alterarQuartoFinal.php", true);

            xmlhttp.setRequestHeader(
                "Content-type", "application/x-www-form-urlencoded"
            );

            // envia os valores preenchidos
            xmlhttp.send(
                "id=" + encodeURIComponent(id) +
                "&numero=" + encodeURIComponent(numero) +
                "&capacidade=" + encodeURIComponent(capacidade) +
                "&descricao=" + encodeURIComponent(descricao) +
                "&valorDiaria=" + encodeURIComponent(valorDiaria) +
                "&status=" + encodeURIComponent(status)
            );
        }
    </script>

    <main>
        <h2>Alterar Quarto</h2>

        <form action="" method="POST">
            ID:
            <input type="number" id="id" value="<?php echo $linha['idQuarto']; ?>" readonly>
            <br>

            Número do quarto:
            <input type="number" id="numero" min="1" value="<?php echo $linha['numero']; ?>" required>
            <br>

            Capacidade:
            <select id="capacidade">
                <option value="4"
                    <?php if ($linha['capacidade'] == 4) echo "selected"; ?>>
                    4 camas - Com banheiro
                </option>

                <option value="8"
                    <?php if ($linha['capacidade'] == 8) echo "selected"; ?>>
                    8 camas - Sem banheiro
                </option>

                <option value="12"
                    <?php if ($linha['capacidade'] == 12) echo "selected"; ?>>
                    12 camas - Com banheiro
                </option>
            </select>
            <br>

            Descrição:
            <input type="text" id="descricao" maxlength="255"
                value="<?php echo htmlspecialchars($linha['descricao']); ?>">
            <br>

            Valor da diária por cama:
            <input type="number" id="valorDiaria" step="0.01" min="0.01"
                value="<?php echo $linha['valorDiaria']; ?>" required>
            <br>

            Status:
            <select id="status">
                <option value="Ativo"
                    <?php if ($linha['status'] == "Ativo") echo "selected"; ?>>
                    Ativo
                </option>

                <option value="Inativo"
                    <?php if ($linha['status'] == "Inativo") echo "selected"; ?>>
                    Inativo
                </option>
            </select>
            <br>

            <input type="button" value="Alterar Quarto" onclick="AlterarQuarto()">

        </form>

        <p id="msg"></p>

        <a href="pedeQuarto.html">Voltar</a>
    </main>

</body>
</html>