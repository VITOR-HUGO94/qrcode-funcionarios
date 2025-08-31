<?php
// index.php
require_once "db.php";

// Verifica se foi passado um ID de funcionário via GET (ex: index.php?id=1)
$funcionario = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM funcionarios WHERE id = $id";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $funcionario = $resultado->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Consulta Funcionário</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap para deixar bonito -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center mb-4">Consulta de Funcionário via QR Code</h2>

    <?php if ($funcionario): ?>
        <div class="card shadow p-4">
            <h4 class="mb-3">Dados do Funcionário</h4>
            <p><strong>Nome:</strong> <?= htmlspecialchars($funcionario['nome']) ?></p>
            <p><strong>Cargo:</strong> <?= htmlspecialchars($funcionario['cargo']) ?></p>
            <p><strong>Departamento:</strong> <?= htmlspecialchars($funcionario['departamento']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($funcionario['email']) ?></p>
        </div>
    <?php elseif (isset($_GET['id'])): ?>
        <div class="alert alert-danger">Funcionário não encontrado!</div>
    <?php else: ?>
        <div class="alert alert-info">Escaneie um QR Code de funcionário para visualizar as informações.</div>
    <?php endif; ?>
</div>

</body>
</html>
