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
    $numero = $_GET["numero"] ?? "";
    $qtd_vagas = $_GET["qtd_vagas"] ?? 0;
    $caracteristica = $_GET["caracteristica"] ?? "";

    if ($qtd_vagas != 4 && $qtd_vagas != 8 && $qtd_vagas != 12) {
        echo "quantidade de vagas deve ser 4, 8 ou 12";
    }

    $tem_banheiro = ($qtd_vagas == 4 || $qtd_vagas == 12) ? "sim" : "nao";

    $sql = "INSERT INTO quarto (numero, qtd_vagas, tem_banheiro, caracteristica) VALUES ('$numero', $qtd_vagas, '$tem_banheiro', '$caracteristica')";
    if ($conn->query($sql) === TRUE) {
        echo "quarto cadastrado";
    } else {
        echo "erro ao cadastrar quarto";
    }
}
?>