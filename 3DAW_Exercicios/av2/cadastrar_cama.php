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
    $idcama = $_GET("idcama");
    $idquarto = $_GET("idquarto");
    $idcaracteristica = $_GET("idcaracteristica");
    $status = $_GET("status");

    $sql = "INSERT into cama (id, idcama, idquarto, idcaracteristica, status) VALUES ($id, $idcama, $idquarto, $idcaracteristica, $status)";
    if ($conn->query($sql) === TRUE) {
        echo "cama cadastrada";
    } else {
        echo "erro ao cadastrar cama";
    }
}
?>
