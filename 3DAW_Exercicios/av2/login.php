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
    $usuario = $_GET["usuario"] ?? "";
    $senha = $_GET["senha"] ?? "";

    $sql = "SELECT perfil FROM usuario WHERE usuario = '$usuario' AND senha = '$senha'";
    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {
        $linha = $res->fetch_assoc();
        echo $linha["perfil"];
    } else {
        echo "Usuário ou senha inválidos";
    }
}

$conn->close();
?>