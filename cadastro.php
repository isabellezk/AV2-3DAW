<?php
    include "includes/conexao.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $nome = mysqli_real_escape_string($con, $_POST['nome']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $telefone = mysqli_real_escape_string($con, $_POST['telefone']);
        $senha = $_POST['senha'];

        // verificando os campos obrigatórios
        if ($nome == "" || $email == "" || $senha == "") {

            echo json_encode("Preencha os campos obrigatórios!");
            exit;
        }

        // verificando se o email já está cadastrado
        $sql = "SELECT * FROM usuario WHERE email = '$email'";
        $resultado = mysqli_query($con, $sql);

        if (mysqli_num_rows($resultado) > 0) {

            echo json_encode("Esse email já está cadastrado!");
            exit;
        }

        // protegendo a senha do usuário
        $senha = password_hash($senha, PASSWORD_DEFAULT);

        // cadastrando o cliente
        $sql = "INSERT INTO usuario
                (nome, email, telefone, senha, tipo)
                VALUES
                ('$nome', '$email', '$telefone', '$senha', 'cliente')";

        $resultado = mysqli_query($con, $sql);

        if ($resultado) {
            $resp = "Cadastro realizado com sucesso!";
        } else {
            $resp = "Erro ao realizar cadastro!";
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
    <title>Cadastro</title>
    <link rel="stylesheet" href="/albergue/css/style.css">
</head>
<body>
    <script>
        function Cadastrar() {

            let nome = document.getElementById("nome").value;
            let email = document.getElementById("email").value;
            let telefone = document.getElementById("telefone").value;
            let senha = document.getElementById("senha").value;
            let confirmarSenha = document.getElementById("confirmarSenha").value;

            // validação dos campos obrigatórios
            if (nome === "" || email === "" || senha === "") {

                alert("Preencha os campos obrigatórios!");
                return;
            }

            // verificando se as senhas são iguais
            if (senha !== confirmarSenha) {

                alert("As senhas não são iguais!");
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
            xmlhttp.open("POST", "cadastro.php", true);

            xmlhttp.setRequestHeader(
                "Content-type", "application/x-www-form-urlencoded"
            );

            // envia os valores preenchidos
            xmlhttp.send(
                "nome=" + encodeURIComponent(nome) +
                "&email=" + encodeURIComponent(email) +
                "&telefone=" + encodeURIComponent(telefone) +
                "&senha=" + encodeURIComponent(senha)
            );
        }
    </script>

    <header>
        <h1>Albergue do Sr. Almeida</h1>
    </header>

    <main>
        <h2>Cadastro</h2>

        <form action="" method="POST">
            Nome: <input type="text" id="nome" maxlength="100" required>
            <br>

            Email: <input type="email" id="email" maxlength="100" required>
            <br>

            Telefone: <input type="text" id="telefone" maxlength="20">
            <br>

            Senha: <input type="password" id="senha" required>
            <br>

            Confirmar senha: <input type="password" id="confirmarSenha" required>
            <br>

            <input type="button" value="Cadastrar" onclick="Cadastrar()">
        </form>

        <p id="msg"></p>

        <a href="login.php">Já possui uma conta? Entre aqui</a>
        <br>
        <a href="index.php">Voltar</a>
    </main>

</body>
</html>