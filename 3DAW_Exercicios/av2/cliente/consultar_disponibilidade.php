<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error) {
    die("Conexão com o banco de dados falhou");
}

$data_inicio = $_GET["data_inicio"] ?? "";
$dias = $_GET["dias"] ?? 1;
if ($dias < 1) $dias = 1;

if ($data_inicio == "") {
    echo "Escolha uma data inicial";
} else {
    $data_fim = date("Y-m-d", strtotime($data_inicio . " + $dias days"));
    echo "Período: $data_inicio (12:00) até $data_fim (12:00)<br><br>";

    $res_quartos = $conn->query("SELECT id, numero, qtd_vagas, tem_banheiro, caracteristica FROM quarto");

    if ($res_quartos && $res_quartos->num_rows > 0) {
        while ($q = $res_quartos->fetch_assoc()) {
            $idq = $q["id"];
            echo "Quarto ID: {$q['id']} | Nº: {$q['numero']} | Vagas: {$q['qtd_vagas']} | Banheiro: {$q['tem_banheiro']} | Detalhes: {$q['caracteristica']}<br>";

            $conf_q = $conn->query("SELECT id FROM reserva WHERE status = 'ativa' AND id_quarto = $idq AND data_inicio < '$data_fim' AND data_fim > '$data_inicio'");

            if ($conf_q && $conf_q->num_rows > 0) {
                echo "Indisponível no período<br><br>";
            } else {
                echo "Quarto disponível<br>";
                $res_camas = $conn->query("SELECT id, idcama, idcaracteristica FROM cama WHERE idquarto = $idq");

                if ($res_camas && $res_camas->num_rows > 0) {
                    while ($c = $res_camas->fetch_assoc()) {
                        $idc = $c["id"];
                        $conf_c = $conn->query("SELECT id FROM reserva WHERE status = 'ativa' AND id_cama = $idc AND data_inicio < '$data_fim' AND data_fim > '$data_inicio'");
                        
                        if ($conf_c && $conf_c->num_rows > 0) {
                            echo "- Vaga/Cama ID: {$c['id']} -> Ocupada<br>";
                        } else {
                            echo "- Vaga/Cama ID: {$c['id']} | Cód: {$c['idcama']} | Banheiro no quarto: {$q['tem_banheiro']} | Detalhes: {$q['caracteristica']} | Carac ID: {$c['idcaracteristica']} -> Livre<br>";
                        }
                    }
                }
                echo "<br>";
            }
        }
    } else {
        echo "Nenhum quarto cadastrado";
    }
}
?>