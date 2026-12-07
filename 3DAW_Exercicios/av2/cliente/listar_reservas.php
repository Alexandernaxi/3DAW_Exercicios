<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["true" => false, "mensagem" => "Conexão com o banco de dados falhou"]);
} else {
    $usuario = $_GET["usuario"] ?? "";
    $sql = "SELECT id, tipo_reserva, id_quarto, id_cama, data_inicio, dias, data_fim, status FROM reserva WHERE usuario = '$usuario'";
    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {
        $reservas = [];
        while ($r = $res->fetch_assoc()) {
            $r["id_cama"] = $r["id_cama"] ?? "-";
            $reservas[] = $r;
        }
        echo json_encode($reservas);
    } else {
        echo json_encode(["true" => false, "mensagem" => "Nenhuma reserva encontrada"]);
    }
}
?>
