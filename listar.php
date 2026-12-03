<?php

include "config/conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";

$sql = "SELECT * FROM tb_servicos WHERE nome_servico LIKE '%$pesquisa%'";
$resultado = $conexao->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Serviços | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="guia.png">
</head>

<body>

    <div class="container">

        <img src="logo_deitada.png" alt="Logo">
        <p class="subtitulo">Serviços cadastrados no Pet Shop</p>

        <div class="formulario">

            <h2>Lista de Serviços</h2>
            <form action= "listar.php" method="GET">
                <input type="text" name="pesquisa" placeholder="Digite o nome do serviço">
                <button type="submit">🔍 Pesquisar</button>
                <a href="listar.php">Limpar</a>
            </form>

            <br><br>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Preço</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Ação</th>
                </tr>

                <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>

                    <tr>
                        <td><?php echo $produto["id_servico"]; ?></td>
                        <td><?php echo htmlspecialchars($produto["nome_servico"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["descricao"]); ?></td>
                        <td>R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></td>
                        <td><?php echo $produto["data"]; ?></td>
                        <td><?php echo $produto["horario"]; ?></td>
                        <td>
                            <a href="editar_servico.php?id=<?php echo $produto["id_servico"]; ?>">
                                Editar
                            </a>
                            |
                            <a href="excluir.php?id=<?php echo $produto["id_servico"]; ?>"
                            onclick="return confirm('Deseja mesmo excluir este serviço?')">
                                Excluir
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            </table>

            <a href="cadastrar.html" ><button type="">Voltar ao cadastro</button>
            <a href="index.php"><button type="">Voltar ao início</button>

        </div>

    </div>

</body>
</html>
