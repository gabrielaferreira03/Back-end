<?php

include "config/conexao.php";

$id = $_GET["id"];

$sql = "SELECT * FROM tb_pets WHERE id_pet = $id";

$resultado = $conexao->query($sql);

$pet = $resultado->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pet | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="guia.png">
</head>

<body>

    <div class="container">

        <img src="logo_deitada.png" alt="Logo">

        <div class="formulario">

            <h2>Alterar Pet</h2>

            <form action="atualizar_pet.php" method="POST">

                <input type="hidden" name="id_pet"
                       value="<?php echo $pet["id_pet"]; ?>">

                <label for="pet">Nome do pet:</label>
                <input type="text" id="pet" name="pet"
                       value="<?php echo htmlspecialchars($pet["nome_pet"]); ?>"
                       required>

                <label for="dono">Dono (nome do cliente):</label>
                <input type="text" id="dono" name="dono"
                       value="<?php echo htmlspecialchars($pet["dono_pet"]); ?>"
                       required>

                <label for="especie">Espécie:</label>
                <select id="especie" name="especie" required>
                    <option value="" disabled selected>Selecione...</option>
                    <option value="Cachorro"
                        <?php if ($pet["especie"] == "Cachorro") echo "selected"; ?>>
                        Cachorro
                    </option>
                    <option value="Gato"
                        <?php if ($pet["especie"] == "Gato") echo "selected"; ?>>
                        Gato
                    </option>
                    <option value="Ave"
                        <?php if ($pet["especie"] == "Ave") echo "selected"; ?>>
                        Ave
                    </option>
                    <option value="Roedor"
                        <?php if ($pet["especie"] == "Roedor") echo "selected"; ?>>
                        Roedor
                    </option>
                    <option value="Outros"
                        <?php if ($pet["especie"] == "Outros") echo "selected"; ?>>
                        Outros
                    </option>
                </select>

                <label for="raca">Raça:</label>
                <input type="text" id="raca" name="raca"
                       value="<?php echo htmlspecialchars($pet["raca"]); ?>"
                       required>

                <label for="sexo">Sexo:</label>
                <select id="sexo" name="sexo" required>
                    <option value="" disabled selected>Selecione...</option>
                    <option value="Macho"
                        <?php if ($pet["sexo"] == "Macho") echo "selected"; ?>>
                        Macho
                    </option>
                    <option value="Fêmea"
                        <?php if ($pet["sexo"] == "Fêmea") echo "selected"; ?>>
                        Fêmea
                    </option>
                </select>

                <label for="quantidade">Idade:</label>
                <input type="number" id="idade" name="idade"
                       min="0"
                       value="<?php echo $pet["idade"]; ?>"
                       required>

                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>