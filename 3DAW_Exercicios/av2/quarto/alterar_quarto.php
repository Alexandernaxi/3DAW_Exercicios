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
    $numero = $_GET["numero"] ?? "";
    $qtd_vagas = $_GET["qtd_vagas"] ?? 0;
    $caracteristica = $_GET["caracteristica"] ?? "";

    if ($qtd_vagas != 4 && $qtd_vagas != 8 && $qtd_vagas != 12) {
        echo json_encode(["true" => false, "mensagem" => "quantidade de vagas deve ser 4, 8 ou 12"]);
    } else {
        $tem_banheiro = ($qtd_vagas == 4 || $qtd_vagas == 12) ? "sim" : "nao";

        $sql = "UPDATE quarto SET numero = '$numero', qtd_vagas = $qtd_vagas, tem_banheiro = '$tem_banheiro', caracteristica = '$caracteristica' WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            if ($conn->affected_rows > 0) {
                echo json_encode(["true" => true, "mensagem" => "quarto alterado"]);
            } else {
                echo json_encode(["true" => false, "mensagem" => "id de quarto nao existe"]);
            }
        } else {
            echo json_encode(["true" => false, "mensagem" => "erro ao alterar quarto"]);
        }
    }
}
?>
