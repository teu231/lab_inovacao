<?php

include("../config/conexao.php");

$codigo = $_GET["codigo"];

$sql = "SELECT *
FROM rastreios
WHERE codigo = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $codigo);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {

    die("Código não encontrado");
}

$rastreio = $resultado->fetch_assoc();

$sqlMov = "SELECT *
FROM movimentacoes
WHERE rastreio_id = ?
ORDER BY data_movimentacao ASC";

$stmtMov = $conn->prepare($sqlMov);

$stmtMov->bind_param("i", $rastreio["id"]);

$stmtMov->execute();

$resultadoMov = $stmtMov->get_result();

?>

<!DOCTYPE html>

<html>

<head>

    <title>Resultado</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Informações do rastreamento </h1>

    <p>
        <strong>Código:</strong>
        <?= $rastreio["codigo"] ?>
    </p>

    <p>
        <strong>Previsão de entrega:</strong>
        <?= $rastreio["previsao_entrega"] ?>
    </p>

    <h2>Movimentações</h2>

    <?php while($mov = $resultadoMov->fetch_assoc()) { ?>

        <div class="movimentacao">

            <p>
                <strong>Status:</strong>
                <?= $mov["status"] ?>
            </p>

            <p>
                <strong>Data:</strong>
                <?= $mov["data_movimentacao"] ?>
            </p>

        </div>

    <?php } ?>

</div>

</body>

</html>
