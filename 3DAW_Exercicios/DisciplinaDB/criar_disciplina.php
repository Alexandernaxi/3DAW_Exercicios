<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "alevis_disciplina";

$conn = new mysqli($server, $host, $password, $database);
if($conn->connect_error) {
   die("Não foi possível fazer a conexão com o banco de dados.");
}

if($_SERVER['REQUEST_METHOD'] == 'GET') {
   $nome = $_GET["nome"];
   $sigla = $_GET["sigla"];
   $carga = $_GET["carga"];

$sql = "Insert into disciplina (nome, sigla, carga) VALUES ('$nome', '$sigla', $carga)";
if($conn->query($sql) === TRUE) {
   echo "Disciplina cadastrada";
} else {
   echo "Não foi possível cadastrar a disciplina";
}
}
?>