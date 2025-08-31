<?php
session_start();
include("../db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $cargo = $_POST['cargo'];
    $departamento = $_POST['departamento'];
    $email = $_POST['email'];

    $sql = "INSERT INTO funcionarios (nome, cargo, departamento, email)
            VALUES ('$nome', '$cargo', '$departamento', '$email')";
    $conn->query($sql);
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Adicionar Funcionário</title></head>
<body>
<h2>Novo Funcionário</h2>
<form method="POST">
    Nome: <input type="text" name="nome"><br>
    Cargo: <input type="text" name="cargo"><br>
    Departamento: <input type="text" name="departamento"><br>
    Email: <input type="text" name="email"><br>
    <button type="submit">Salvar</button>
</form>
</body>
</html>