<?php

include "config/conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";

$sql = "SELECT * FROM tb_pets WHERE nome_pet LIKE '%$pesquisa%'";
$resultado = $conexao->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Pets | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="guia.png">
</head>

<body  class="pagina-pet">

    <div class="container">

        <img src="logo_deitada.png" alt="Logo">
        <p class="subtitulo">Pets cadastrados no Pet Shop</p>

        <div class="formulario">

            <h2>Lista de Pets</h2>
            <form action= "listar_pets.php" method="GET">
                <input type="text" name="pesquisa" placeholder="Digite o nome do pet">
                <button type="submit">🔍 Pesquisar</button>
                <a href="listar_pets.php">Limpar</a>
            </form>

            <br><br>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Dono</th>
                    <th>Espécie</th>
                    <th>Raça</th>
                    <th>Sexo</th>
                    <th>Idade</th>
                    <th>Ações</th>
                </tr>

                <?php while ($pet = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>

                    <tr>
                        <td><?php echo $pet["id_pet"]; ?></td>
                        <td>
                            <?php  if ($pet["foto"]): ?>
                                <img width="70px" src="uploads/<?= $pet["foto"] ?>"
                            <?php else: ?>
                                <span>Sem imagem</span>
                            <?php endif; ?>

                        </td>
                        <td><?php echo htmlspecialchars($pet["nome_pet"]); ?></td>
                        <td><?php echo htmlspecialchars($pet["dono_pet"]); ?></td>
                        <td><?php echo $pet["especie"]; ?></td>
                        <td><?php echo $pet["raca"]; ?></td>
                        <td><?php echo $pet["sexo"]; ?></td>
                        <td><?php echo $pet["idade"]; ?></td>
                        <td>
                            <a href="editar_pet.php?id=<?php echo $pet["id_pet"]; ?>">
                                Editar
                            </a>
                            |
                            <a href="excluir_pet.php?id=<?php echo $pet["id_pet"]; ?>"
                            onclick="return confirm('Deseja mesmo excluir este produto?')">
                                Excluir
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            </table>

            <a href="cadastrar_pet.html" class="botao">Voltar</a>

        </div>

    </div>

</body>
</html>
