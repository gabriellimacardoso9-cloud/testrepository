<?php
session_start();
if (!isset($_SESSION['usuario'])) {
header('Location: index.php');
exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>UMCRICK - Dashboard</title>
<style>
body {margin: 0;font-family: Arial, sans-serif;background-color: #000; color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh;}
h1 {margin-bottom: 20px;}
a {color: #00FF00; text-decoration: none;}
</style>
</head>
<body>
<h1>Bem-vindo, <?php echo $_SESSION['usuario']['nome']; ?>!</h1>
<a href="logout.php">Sair</a>
</body>
</html>