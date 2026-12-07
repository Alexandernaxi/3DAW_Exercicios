<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["true" => false, "mensagem" => "Conexão com o banco de dados falhou"]);
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $id = $_GET["id"] ?? "";

    $sql = "DELETE FROM quarto WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo json_encode(["true" => true, "mensagem" => "quarto excluido"]);
        } else {
            echo json_encode(["true" => false, "mensagem" => "id de quarto nao existe"]);
        }
    } else {
        echo json_encode(["true" => false, "mensagem" => "erro ao excluir quarto"]);
    }
}
?>
