<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["true" => false, "mensagem" => "Conexão com o banco de dados falhou"]);
} else {
    $sql = "SELECT id, idcama, idquarto, status FROM `cama`";
    $listar = $conn->query($sql);

    if ($listar === false) {
        echo json_encode(["true" => false, "mensagem" => "Erro ao listar camas"]);
    } elseif ($listar->num_rows > 0) {
        $camas = [];
        while ($linha = $listar->fetch_assoc()) {
            $camas[] = $linha;
        }
        echo json_encode($camas);
    } else {
        echo json_encode(["true" => false, "mensagem" => "Nenhuma cama cadastrada"]);
    }
}
?>
