<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["true" => false, "mensagem" => "Conexão com o banco de dados falhou"]);
} else {
    $sql = "SELECT id, numero, qtd_vagas, tem_banheiro, caracteristica FROM quarto";
    $listar = $conn->query($sql);

    if ($listar && $listar->num_rows > 0) {
        $quartos = [];
        while ($linha = $listar->fetch_assoc()) {
            $quartos[] = $linha;
        }
        echo json_encode($quartos);
    } else {
        echo json_encode(["true" => false, "mensagem" => "Nenhum quarto cadastrado"]);
    }
}
?>
