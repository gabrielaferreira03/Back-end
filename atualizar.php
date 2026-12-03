<?php

include "config/conexao.php";

$id = $_POST["id"];
$nome = $_POST["nome"];
$desc = $_POST["desc"];
$preco = $_POST["preco"];
$data = $_POST["data"];
$horario = $_POST["horario"];

$sql = "UPDATE tb_produtos SET
    nome = '$nome',
    desc = '$desc',
    preco = '$preco',
    data = '$data',
    horario = '$data'
    WHERE id_servico = $id";

if ($conexao->query($sql)) {
    echo "✅ Serviço atualizado com sucesso!";
}
else {
    echo "❌ Erro ao atualizar o serviço!";
}

echo "<br><a href='listar.php'>Voltar para a lista</a>";
?>