<?php

header("Content-Type: application/json");

include("../config/conexao.php");

$dados = json_decode(file_get_contents("php://input"), true);

if (!isset($dados["pedido"]) || !isset($dados["estado"])) {
    http_response_code(400);
    echo json_encode([
        "erro" => "Pedido e estado são obrigatórios"
    ]);

    exit;
}

$pedido = $dados["pedido"];
$estado = strtoupper(trim($dados["estado"]));

$estados = [
    "AC","AL","AP","AM","BA","CE","DF","ES",
    "GO","MA","MT","MS","MG","PA","PB","PR",
    "PE","PI","RJ","RN","RS","RO","RR","SC",
    "SP","SE","TO"
];

if (!in_array($estado, $estados)) {
    http_response_code(400);
    echo json_encode([
        "erro" => "Estado inválido"
    ]);

    exit;
}

$codigo = $estado . date("Ymd") . $pedido;


$previsaoEntrega = date(
    "Y-m-d",
    strtotime("+5 days")
);  

$sql = "INSERT INTO rastreios
(
    codigo,
    pedido,
    estado_destino,
    previsao_entrega
)
VALUES
(
    ?, ?, ?, ?
)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "siss",
    $codigo,
    $pedido,
    $estado,
    $previsaoEntrega
);

$stmt->execute();

$rastreioId = $conn->insert_id;

$statusInicial = "ENVIADO";

$sqlMov = "INSERT INTO movimentacoes
(
    rastreio_id,
    status
)
VALUES
(
    ?, ?
)";
$stmtMov = $conn->prepare($sqlMov);

$stmtMov->bind_param(
    "is",
    $rastreioId,
    $statusInicial
);

$stmtMov->execute();

echo json_encode([
    "mensagem" => "Rastreio criado com sucesso",
    "codigo_rastreio" => $codigo,
    "previsao_entrega" => $previsaoEntrega
]);
