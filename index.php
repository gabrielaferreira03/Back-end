<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Bicho Bom - Inicial</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="guia.png">
</head>

<body>

    <div class="container">

        <img src="bichobom.png" alt="Logo">

        <h2>Bem-vindo, <?php echo $_SESSION["usuario"]; ?>!</h2>

        <p>Você está conectado ao sistema.</p>

        <a href="cadastrar_pet.html">Cadastrar Pet</a>
        <br><br>

        <a href="listar_pets.php">Listar Pets</a>
        <br><br>

        <a href="cadastrar.html">Cadastrar Serviço</a>
        <br><br>

        <a href="listar.php">Listar Serviços</a>
        <br><br>

        <a href="logout.php">🏃‍♀️‍➡️Sair</a>

    </div>

</body>
</html>