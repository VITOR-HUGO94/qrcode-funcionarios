<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include("../db.php");
$result = $conn->query("SELECT * FROM funcionarios");
?>
<!DOCTYPE html>
<html>
<head><title>Painel Admin</title></head>
<body>
<h2>Painel do Administrador</h2>
<a href="add_funcionario.php">+ Adicionar Funcionário</a>
<a href="logout.php">Sair</a>
<hr>
<table border="1" cellpadding="5">
<tr><th>Nome</th><th>Cargo</th><th>Departamento</th><th>Email</th><th>QR Code</th></tr>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['nome'] ?></td>
<td><?= $row['cargo'] ?></td>
<td><?= $row['departamento'] ?></td>
<td><?= $row['email'] ?></td>
<td><a href="qrcode.php?id=<?= $row['id'] ?>">Gerar QR</a></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>