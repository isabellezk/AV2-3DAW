<?php
    include "../includes/verificaCliente.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consultar Disponibilidade</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include "../includes/menuCliente.php"; ?>

    <main>
        <h2>Consultar Disponibilidade</h2>

        <p>Selecione o período da sua hospedagem.</p>

        <form action="consultarDisponibilidade.php" method="GET">
            Data de entrada: <input type="date" name="dataInicio" required>
            <br>

            Data de saída: <input type="date" name="dataFim" required>
            <br>

            Tipo de reserva:
            <select name="tipo">
                <option value="Cama">Cama</option>
                <option value="Quarto">Quarto inteiro</option>
            </select>
            <br>

            <input type="submit" value="Consultar">
        </form>

        <p>O horário de entrada e saída é às 12h.</p>

    </main>

</body>
</html>