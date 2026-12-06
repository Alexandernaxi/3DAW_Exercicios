<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    die("Conexão com o banco de dados falhou");
}

$usuario = $_GET["usuario"] ?? "";
$sql = "SELECT id, tipo_reserva, id_quarto, id_cama, data_inicio, dias, data_fim, status FROM reserva WHERE usuario = '$usuario'";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        echo "ID: " . $r["id"] . "<br>";
        echo "Tipo: " . $r["tipo_reserva"] . "<br>";
        echo "Quarto: " . $r["id_quarto"] . "<br>";
        echo "Cama: " . ($r["id_cama"] ?? "-") . "<br>";
        echo "Período: " . $r["data_inicio"] . " até " . $r["data_fim"] . " (" . $r["dias"] . " dia(s))<br>";
        echo "Status: " . $r["status"] . "<br><br>";
    }
} else {
    echo "Nenhuma reserva encontrada";
}
?>