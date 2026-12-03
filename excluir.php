<?php

include "config/conexao.php";

$id = $_GET["id"];

$sql = "DELETE FROM tb_servicos WHERE id_servico = $id";

if ($conexao->query($sql)){
    echo "✅ Serviço excluído com sucesso!";
}
else {
    echo "❌ Erro ao excluir o serviço!";
}

echo "<br><a href='listar.php'>Voltar para a lista</a>";
?>