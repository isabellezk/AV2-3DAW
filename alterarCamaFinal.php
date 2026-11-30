<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        require_once("../includes/conexao.php");

        $id = $_POST['id'];
        $idQuarto = $_POST['idQuarto'];
        $statuss = $_POST['statuss'];

        $sql = "UPDATE camas
                SET idQuarto = ?, status = ?
                WHERE id = ?";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            die("Erro ao preparar atualização: " . $con->error);
        }

        $stmt->bind_param("sss", $id, $idQuarto, $statuss);

        if ($stmt->execute()) {

            if ($stmt->affected_rows > 0) {
                echo "Cama alterada com sucesso!";
            } else {
                echo "Nenhuma alteração realizada.";
            }

        } else {
            if ($stmt->errno == 1062) {
                echo "Erro: Este id já está cadastrado.";
            } else {
                echo "Erro ao alterar cama: " . $stmt->error;
            }
        }

        $stmt->close();
        $con->close();
    }
?>