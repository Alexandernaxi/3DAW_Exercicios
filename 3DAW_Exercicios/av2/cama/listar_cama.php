<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    die("Conexão com o banco de dados falhou");
}

$sql = "SELECT id, idcama, idquarto, status FROM `cama`";
$listar = $conn->query($sql);

if ($listar === false) {
    echo "Erro ao listar camas";
} elseif ($listar->num_rows > 0) {
    while ($linha = $listar->fetch_assoc()) {
        echo "ID: " . $linha['id'] . "<br>";
        echo "ID Cama: " . $linha['idcama'] . "<br>";
        echo "ID Quarto: " . $linha['idquarto'] . "<br>";
        echo "Status: " . $linha['status'] . "<br><br>";
    }
} else {
    echo "Nenhuma cama cadastrada";
}
?>