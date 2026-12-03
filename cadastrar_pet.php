<?php

include "config/conexao.php";

$nome_pet = $_POST["pet"];
$dono_pet = $_POST["dono"];
$especie = $_POST["especie"];
$raca = $_POST["raca"];
$sexo = $_POST["sexo"];
$idade = $_POST["idade"];

$foto = null;

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
    $extensoesPermitidas = ["jpg", "jpeg", "png", "webp"];
    $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

    if(!in_array($extensao, $extensoesPermitidas)){
        die("Formato não permitido. Use JPG, PNG, WEBP.");
    }

    if($_FILES["foto"]["size"] > 2 * 1024 * 1024){
        die("Imagem muito grande.");
    }

    $foto = uniqid("produto_") . "." . $extensao;
    move_uploaded_file($_FILES["foto"]["tmp_name"], "uploads/" . $foto);
}

$sql = "INSERT INTO tb_pets (nome_pet, dono_pet, especie, raca, sexo, idade, foto) 
VALUES ('$nome_pet', '$dono_pet', '$especie', '$raca', '$sexo', '$idade', '$foto')";

if ($conexao->query($sql)){
    echo "Pet cadastrado com sucesso!";
}
else {
    echo "Erro ao cadastrar o pet!";
}

echo "<br><a href='index.php'>Voltar</a>";

?>