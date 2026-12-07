<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["true" => false, "mensagem" => "Conexão com o banco de dados falhou"]);
} else {
    $data_inicio = $_GET["data_inicio"] ?? "";
    $dias = $_GET["dias"] ?? 1;
    if ($dias < 1) $dias = 1;

    if ($data_inicio == "") {
        echo json_encode(["true" => false, "mensagem" => "Escolha uma data inicial"]);
    } else {
        $data_fim = date("Y-m-d", strtotime($data_inicio . " + $dias days"));
        $quartos = [];

        $res_quartos = $conn->query("SELECT id, numero, qtd_vagas, tem_banheiro, caracteristica FROM quarto");

        if ($res_quartos && $res_quartos->num_rows > 0) {
            while ($q = $res_quartos->fetch_assoc()) {
                $idq = $q["id"];
                $conf_q = $conn->query("SELECT id FROM reserva WHERE status = 'ativa' AND id_quarto = $idq AND data_inicio < '$data_fim' AND data_fim > '$data_inicio'");

                if ($conf_q && $conf_q->num_rows > 0) {
                    $q["disponivel"] = false;
                    $q["camas"] = [];
                } else {
                    $q["disponivel"] = true;
                    $camas = [];
                    $res_camas = $conn->query("SELECT id, idcama, idcaracteristica FROM cama WHERE idquarto = $idq");

                    if ($res_camas && $res_camas->num_rows > 0) {
                        while ($c = $res_camas->fetch_assoc()) {
                            $idc = $c["id"];
                            $conf_c = $conn->query("SELECT id FROM reserva WHERE status = 'ativa' AND id_cama = $idc AND data_inicio < '$data_fim' AND data_fim > '$data_inicio'");
                            $c["livre"] = !($conf_c && $conf_c->num_rows > 0);
                            $camas[] = $c;
                        }
                    }
                    $q["camas"] = $camas;
                }

                $q["data_inicio"] = $data_inicio;
                $q["data_fim"] = $data_fim;
                $quartos[] = $q;
            }
            echo json_encode($quartos);
        } else {
            echo json_encode(["true" => false, "mensagem" => "Nenhum quarto cadastrado"]);
        }
    }
}
?>
