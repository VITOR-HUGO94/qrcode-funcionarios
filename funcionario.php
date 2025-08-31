<?php
include("db.php");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM funcionarios WHERE id=$id");
$func = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Funcionário</title></head>
<body>
<h2>Dados do Funcionário</h2>
<p><b>Nome:</b> <?= $func['nome'] ?></p>
<p><b>Cargo:</b> <?= $func['cargo'] ?></p>
<p><b>Departamento:</b> <?= $func['departamento'] ?></p>
<p><b>Email:</b> <?= $func['email'] ?></p>
</body>
</html>