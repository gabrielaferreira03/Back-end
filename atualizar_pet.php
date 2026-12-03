<?php

include "config/conexao.php";

$id = $_POST["id_pet"];
$nome_pet = $_POST["pet"];
$dono_pet = $_POST["dono"];
$especie = $_POST["especie"];
$raca = $_POST["raca"];
$sexo = $_POST["sexo"];
$idade = $_POST["idade"];

$sql = "UPDATE tb_pets SET
    nome_pet = '$nome_pet',
    dono_pet = '$dono_pet',
    especie = '$especie',
    raca = '$raca',
    sexo = '$sexo',
    idade = '$idade'
    WHERE id_pet = $id";

if ($conexao->query($sql)) {
    echo "✅ Pet atualizado com sucesso!";
}
else {
    echo "❌ Erro ao atualizar o pet!";
}

echo "<br><a href='listar_pets.php'>Voltar para a lista</a>";
echo "<br><a href='index.php'>Voltar para o início</a>";
?>