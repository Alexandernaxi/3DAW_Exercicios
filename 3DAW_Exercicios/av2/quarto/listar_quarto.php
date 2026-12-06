<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    die("Conexão com o banco de dados falhou");
}

$sql = "SELECT id, numero, qtd_vagas, tem_banheiro, caracteristica FROM quarto";
$listar = $conn->query($sql);

if ($listar && $listar->num_rows > 0) {
    while ($linha = $listar->fetch_assoc()) {
        echo "ID: " . $linha['id'] . "<br>";
        echo "Número: " . $linha['numero'] . "<br>";
        echo "Quantidade de vagas: " . $linha['qtd_vagas'] . "<br>";
        echo "Tem banheiro: " . $linha['tem_banheiro'] . "<br>";
        echo "Característica: " . $linha['caracteristica'] . "<br><br>";
    }
} else {
    echo "Nenhum quarto cadastrado";
}
?>