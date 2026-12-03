<?php

include "config/conexao.php";

$nome = $_POST["nome"];
$desc = $_POST["desc"];
$preco = $_POST["preco"];
$data = $_POST["data"];
$horario = $_POST["horario"];

$sql = "INSERT INTO tb_servicos (nome_servico, descricao, preco, data, horario) VALUES ('$nome', '$desc', '$preco', '$data', '$horario')";

if ($conexao->query($sql)){
    echo "Serviço cadastrado com sucesso!";
}
else {
    echo "Erro ao cadastrar o serviço!";
}

echo "<br><a href='cadastrar.html'>Voltar</a>";

?>