<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["true" => false, "mensagem" => "Conexão com o banco de dados falhou"]);
} else {
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        $idcama = $_GET['idcama'] ?? '';
        $idquarto = $_GET['idquarto'] ?? '';
        $status = $_GET['status'] ?? 'livre';

        $checkQuarto = $conn->query("SELECT id FROM quarto WHERE id = $idquarto");
        if (!$checkQuarto || $checkQuarto->num_rows === 0) {
            echo json_encode(["true" => false, "mensagem" => "Erro: Quarto informado não existe."]);
        } else {
            $sql = "INSERT INTO cama (idcama, idquarto, status) VALUES ($idcama, $idquarto, '$status')";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(["true" => true, "mensagem" => "cama cadastrada"]);
            } else {
                echo json_encode(["true" => false, "mensagem" => "erro ao cadastrar cama"]);
            }
        }
    }
}
?>
