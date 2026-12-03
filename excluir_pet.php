<?php

include "config/conexao.php";

$id = $_GET["id"];

$sql = "DELETE FROM tb_pets WHERE id_pet = $id";

if ($conexao->query($sql)){
    echo "✅ Pet excluído com sucesso!";
}
else {
    echo "❌ Erro ao excluir o pet!";
}

echo "<br><a href='listar.php'>Voltar para a lista</a>";
?>