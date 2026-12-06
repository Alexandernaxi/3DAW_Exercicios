<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    die("Conexão com o banco de dados falhou");
}

$id = $_GET['id'] ?? '';
$res = $conn->query("SELECT data_inicio, status FROM reserva WHERE id = $id");

if (!$res || $res->num_rows == 0) {
    echo "Reserva não encontrada";
    exit;
}

$linha = $res->fetch_assoc();
if ($linha["status"] != "ativa") {
    echo "Reserva já cancelada";
    exit;
}

$dias_faltando = (strtotime($linha["data_inicio"]) - strtotime(date("Y-m-d"))) / 86400;
if ($dias_faltando < 3) {
    echo "Cancelamento só até 3 dias antes";
    exit;
}

echo ($conn->query("UPDATE reserva SET status = 'cancelada', pagamento = 'cancelado' WHERE id = $id") === TRUE) ? "Reserva cancelada" : "Erro ao cancelar";
?>