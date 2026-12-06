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
    $id = $_GET["id"] ?? "";

    $sql = "DELETE FROM quarto WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo "quarto excluido";
        } else {
            echo "id de quarto nao existe";
        }
    } else {
        echo "erro ao excluir quarto";
    }
}
?>