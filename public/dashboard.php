<?php
require_once "../controllers/AuthController.php";

$auth = new AuthController();

if (!$auth->isAuthenticated()) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Bem-vindo, <?= $_SESSION["user_name"] ?></h2>
    <a href="logout.php">Sair</a>
</div>

</body>
</html>

