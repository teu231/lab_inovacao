<?php

header("Content-Type: application/json");

include("../config/conexao.php");

$dados = json_decode(file_get_contents("php://input"), true);

$codigo = $dados["codigo"];
$status = strtoupper($dados["status"]);

$sql = "SELECT id
FROM rastreios
WHERE codigo = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $codigo);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    http_response_code(404);
    echo json_encode([
        "erro" => "Código não encontrado"
    ]);

    exit;
}

$rastreio = $resultado->fetch_assoc();

$rastreioId = $rastreio["id"];



$sqlMov = "INSERT INTO movimentacoes
(
    rastreio_id,
    status,
    data_movimentacao
)
VALUES
(
    ?, ?, NOW()
)";

$stmtMov = $conn->prepare($sqlMov);

$stmtMov->bind_param(
    "is",
    $rastreioId,
    $status,
    
);

$stmtMov->execute();

echo json_encode([
    "mensagem" => "Movimentação adicionada"
]);
