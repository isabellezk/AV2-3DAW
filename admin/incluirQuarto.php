<?php
    include "../includes/verificaAdmin.php";
    include "../includes/conexao.php";
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $numero = (int) $_POST['numero'];
        $capacidade = (int) $_POST['capacidade'];
        $descricao = mysqli_real_escape_string($con, $_POST['descricao']);
        $valorDiaria = (float) $_POST['valorDiaria'];

        // verificando se os dados informados são válidos
        if ($numero <= 0 || $valorDiaria <= 0 ||
            ($capacidade != 4 && $capacidade != 8 && $capacidade != 12)) {

            echo json_encode("Dados inválidos!");
            exit;
        }

        // banheiro conforme a regra do minimundo
        if ($capacidade == 8) {
            $banheiro = "Nao";
        } else {
            $banheiro = "Sim";
        }

        // cadastrando o quarto
        $sql = "INSERT INTO quarto
                (numero, capacidade, banheiro, descricao, valorDiaria)
                VALUES
                ($numero, $capacidade, '$banheiro', '$descricao', $valorDiaria)";

        // executa o comando no banco
        $resultado = mysqli_query($con, $sql);

        if ($resultado) {
            $resp = "Quarto cadastrado com sucesso!";
        } else {
            $resp = "Erro ao cadastrar quarto!";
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
    <title>Incluir Quarto</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <script>
        function IncluirQuarto() {

            let numero = document.getElementById("numero").value;
            let capacidade = document.getElementById("capacidade").value;
            let descricao = document.getElementById("descricao").value;
            let valorDiaria = document.getElementById("valorDiaria").value;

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
                    // Converte o JSON e exibe a mensagem
                    let resp = JSON.parse(this.responseText);
                    document.getElementById("msg").textContent = resp;

                } else if (this.readyState == 4) {
                    document.getElementById("msg").textContent = "Erro na requisição.";
                }
            };

            // envia os dados para o próprio arquivo
            xmlhttp.open("POST", "incluirQuarto.php", true);

            xmlhttp.setRequestHeader(
                "Content-type", "application/x-www-form-urlencoded"
            );

            // envia os valores preenchidos
            xmlhttp.send(
                "numero=" + encodeURIComponent(numero) +
                "&capacidade=" + encodeURIComponent(capacidade) +
                "&descricao=" + encodeURIComponent(descricao) +
                "&valorDiaria=" + encodeURIComponent(valorDiaria)
            );
        }
    </script>


    <main>
        <h2>Incluir Quarto</h2>

        <form action="" method="POST">

            Número do quarto:
            <input type="number" id="numero" min="1" required>
            <br>

            Capacidade:
            <select id="capacidade">
                <option value="4">4 camas - Com banheiro</option>
                <option value="8">8 camas - Sem banheiro</option>
                <option value="12">12 camas - Com banheiro</option>
            </select>
            <br>

            Descrição:
            <input type="text" id="descricao" maxlength="255">
            <br>

            Valor da diária por cama:
            <input type="number" id="valorDiaria" step="0.01" min="0.01" required>
            <br>

            <input type="button" value="Incluir Quarto" onclick="IncluirQuarto()">

        </form>

        <p id="msg"></p>

        <a href="gerenciarQuartos.php">Voltar</a>
    </main>

</body>
</html>