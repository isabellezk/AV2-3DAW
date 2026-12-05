<?php
    session_start();

    include "includes/conexao.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $email = mysqli_real_escape_string($con, $_POST['email']);
        $senha = $_POST['senha'];

        // buscando o usuário pelo email
        $sql = "SELECT * FROM usuario WHERE email = '$email'";
        $resultado = mysqli_query($con, $sql);

        if (mysqli_num_rows($resultado) > 0) {

            $linha = mysqli_fetch_assoc($resultado);

            // verificando a senha
            if (password_verify($senha, $linha['senha'])) {

                session_regenerate_id(true);

                // armazenando os dados do usuário na sessão
                $_SESSION['idUsuario'] = $linha['idUsuario'];
                $_SESSION['nome'] = $linha['nome'];
                $_SESSION['tipo'] = $linha['tipo'];

                // verificando o tipo de usuário
                if ($linha['tipo'] == "admin") {
                    $resp = "admin";
                } else {
                    $resp = "cliente";
                }

            } else {
                $resp = "Email ou senha incorretos!";
            }

        } else {
            $resp = "Email ou senha incorretos!";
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
    <title>Login</title>
    <link rel="stylesheet" href="/albergue/css/style.css">
</head>
<body>
    <script>
        function Login() {

            let email = document.getElementById("email").value;
            let senha = document.getElementById("senha").value;

            // validação dos campos obrigatórios
            if (email === "" || senha === "") {

                alert("Preencha todos os campos!");
                return;
            }

            // criando requisicao
            let xmlhttp = new XMLHttpRequest();

            // recebe a resposta enviada pelo PHP
            xmlhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                    let resp = JSON.parse(this.responseText);

                    // direcionando o usuário para sua página
                    if (resp == "admin") {

                        window.location.href = "admin/telaAdmin.php";

                    } else if (resp == "cliente") {

                        window.location.href = "cliente/disponibilidade.php";

                    } else {

                        document.getElementById("msg").textContent = resp;
                    }

                } else if (this.readyState == 4) {

                    document.getElementById("msg").textContent = "Erro na requisição.";
                }
            };

            // envia os dados para o próprio arquivo
            xmlhttp.open("POST", "login.php", true);

            xmlhttp.setRequestHeader(
                "Content-type", "application/x-www-form-urlencoded"
            );

            // envia os valores preenchidos
            xmlhttp.send(
                "email=" + encodeURIComponent(email) +
                "&senha=" + encodeURIComponent(senha)
            );
        }
    </script>

    <header>
        <h1>Albergue do Sr. Almeida</h1>
    </header>

    <main>
        <h2>Login</h2>

        <form action="" method="POST">
            Email: <input type="email" id="email" required>
            <br>

            Senha: <input type="password" id="senha" required>
            <br>

            <input type="button" value="Entrar" onclick="Login()">
        </form>

        <p id="msg"></p>

        <a href="cadastro.php">Criar conta</a>
        <br>
        <a href="index.php">Voltar</a>
    </main>

</body>
</html>