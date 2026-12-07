<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["true" => false, "mensagem" => "Conexão com o banco de dados falhou"]);
} else {
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        $usuario = $_GET["usuario"] ?? "cliente";
        $data_inicio = $_GET["data_inicio"] ?? "";
        $dias = $_GET["dias"] ?? 0;
        $tipo_reserva = $_GET["tipo_reserva"] ?? "vaga";
        $id_quarto = $_GET["id_quarto"] ?? 0;
        $id_cama = $_GET["id_cama"] ?? "";
        $cartao = $_GET["cartao"] ?? "";

        $data_fim = date("Y-m-d", strtotime($data_inicio . " + $dias days"));

        if ($tipo_reserva == "quarto") {
            $filtro = "id_quarto = $id_quarto";
            $cama_val = "NULL";
            $msg_indisp = "Quarto indisponível nesse período";
        } else {
            $filtro = "((tipo_reserva = 'quarto' AND id_quarto = $id_quarto) OR (id_cama = '$id_cama'))";
            $cama_val = "'$id_cama'";
            $msg_indisp = "Vaga ou quarto indisponível nesse período";
        }

        $res_conf = $conn->query("SELECT id FROM reserva WHERE status = 'ativa' AND $filtro AND data_inicio < '$data_fim' AND data_fim > '$data_inicio'");
        if ($res_conf && $res_conf->num_rows > 0) {
            echo json_encode(["true" => false, "mensagem" => $msg_indisp]);
        } else {
            $sql = "INSERT INTO reserva (usuario, tipo_reserva, id_quarto, id_cama, data_inicio, dias, data_fim, cartao, status, pagamento) VALUES ('$usuario', '$tipo_reserva', $id_quarto, $cama_val, '$data_inicio', $dias, '$data_fim', '$cartao', 'ativa', 'aprovado')";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(["true" => true, "mensagem" => "Reserva confirmada ($data_inicio até $data_fim, 12:00)"]);
            } else {
                echo json_encode(["true" => false, "mensagem" => "Erro ao reservar"]);
            }
        }
    }
}
?>
