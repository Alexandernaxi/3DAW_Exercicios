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
    $idcama = $_GET['idcama'] ?? '';
    $idquarto = $_GET['idquarto'] ?? '';
    $status = $_GET['status'] ?? 'livre';

    $checkQuarto = $conn->query("SELECT id FROM quarto WHERE id = $idquarto");
    if (!$checkQuarto || $checkQuarto->num_rows === 0) {
        echo "Erro: Quarto informado não existe.";
    } else {
        $sql = "INSERT INTO cama (idcama, idquarto, status) VALUES ($idcama, $idquarto, '$status')";
        if ($conn->query($sql) === TRUE) {
            echo "cama cadastrada";
        } else {
            echo "erro ao cadastrar cama";
        }
    }
}
?>