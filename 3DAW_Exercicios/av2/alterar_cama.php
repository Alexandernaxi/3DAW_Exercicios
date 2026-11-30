<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = newmysqli($server, $host, $password, $database);
if($conn->connect_error) {
    die("Conexão com o banco de dados falhou");
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $id = $_GET("id");
    $status = $_GET("status");

    $sql = "UPDATE `cama` set `status` = '$status' WHERE `id` = $id";
    if ($conn->query($sql) === TRUE) {
        echo "cama alterada";
    } else {
        echo "erro ao alterar cama";
    }
}
?>
