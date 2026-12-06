<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    die("Conexão com o banco de dados falhou");
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $id = $_GET['id'] ?? '';
    $status = $_GET['status'] ?? '';

    $check = $conn->query("SELECT id FROM cama WHERE id = $id");
    if (!$check || $check->num_rows == 0) {
        echo "Erro: Cama não encontrada.";
    } else {
        $sql = "UPDATE `cama` SET `status` = '$status' WHERE `id` = $id";
        if ($conn->query($sql) === TRUE) {
            echo "cama alterada";
        } else {
            echo "erro ao alterar cama";
        }
    }
}
?>