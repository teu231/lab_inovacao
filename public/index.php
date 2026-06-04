<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema de Rastreamento</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <h1>Consultar Rastreamento</h1>

        <form action="buscar.php" method="GET">

            <input
                type="text"
                name="codigo"
                placeholder="Digite o código de rastreio"
                required
            >

            <button type="submit">
                Buscar
            </button>

        </form>

    </div>

</body>

</html>
