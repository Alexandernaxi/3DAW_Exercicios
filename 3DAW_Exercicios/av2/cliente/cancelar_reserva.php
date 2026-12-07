<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["true" => false, "mensagem" => "Conexão com o banco de dados falhou"]);
} else {
    $id = $_GET['id'] ?? '';
    $res = $conn->query("SELECT data_inicio, status FROM reserva WHERE id = $id");

    if (!$res || $res->num_rows == 0) {
        echo json_encode(["true" => false, "mensagem" => "Reserva não encontrada"]);
    } else {
        $linha = $res->fetch_assoc();

        if ($linha["status"] != "ativa") {
            echo json_encode(["true" => false, "mensagem" => "Reserva já cancelada"]);
        } else {
            $dias_faltando = (strtotime($linha["data_inicio"]) - strtotime(date("Y-m-d"))) / 86400;

            if ($dias_faltando < 3) {
                echo json_encode(["true" => false, "mensagem" => "Cancelamento só até 3 dias antes"]);
            } else {
                if ($conn->query("UPDATE reserva SET status = 'cancelada', pagamento = 'cancelado' WHERE id = $id") === TRUE) {
                    echo json_encode(["true" => true, "mensagem" => "Reserva cancelada"]);
                } else {
                    echo json_encode(["true" => false, "mensagem" => "Erro ao cancelar"]);
                }
            }
        }
    }
}
?>
