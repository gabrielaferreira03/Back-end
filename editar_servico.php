<?php

include "config/conexao.php";

$id = $_GET["id"];

$sql = "SELECT * FROM tb_servicos WHERE id_servico = $id";

$resultado = $conexao->query($sql);

$servico = $resultado->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Serviço | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="guia.png">
</head>

<body>

    <div class="container">

        <img src="logo_deitada.png" alt="Logo">

        <p class="subtitulo">Editar serviço</p>

        <div class="formulario">

            <h2>Alterar Serviço</h2>

            <form action="atualizar.php" method="POST">

                <input type="hidden" name="id"
                    value="<?php echo $servico["id_servico"]; ?>">

                <label for="nome">Nome do servico:</label>
                <input type="text" id="nome" name="nome"
                    value="<?php echo htmlspecialchars($servico["nome_servico"]); ?>"
                    required>

                <label for="nome">Descição:</label>
                <input type="text" id="desc" name="desc"
                    value="<?php echo htmlspecialchars($servico["descricao"]); ?>"
                    required>

                <label for="preco">Valor do serviço (R$):</label>
                <input type="number" id="preco" name="preco"
                min="0.01" step="0.01"
                value="<?php echo $servico["preco"]; ?>"
                required>

                <label for="data">Data:</label>
                <input type="date" id="data" name="data"
                    value="<?php echo htmlspecialchars($servico["data"]); ?>"
                    required>

                <label for="horario">Horário:</label>
                <input type="time" id="horario" name="horario"
                    value="<?php echo htmlspecialchars($servico["horario"]); ?>"
                    required>
                
                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar.php">Voltar para a lista</a><br>
            <a href="index.php">Voltar ao início</a>
        </p>

    </div>

</body>
</html>