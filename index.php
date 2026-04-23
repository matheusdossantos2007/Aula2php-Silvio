<?php
require 'conexao.php';
$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$stmt = $conn->query($sql);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card p-4 shadow">
 
<h3>Usuarios cadastrados</h3>
 
<table class="table table-bordered mt-3">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Ações</th>
</tr>
<?php foreach ($usuarios as $u): ?>
    <tr>
  <td><?= $u['id'] ?></td>
  <td><?= htmlspecialchars($u['nome']) ?></td>
  <td><?= htmlspecialchars($u['email']) ?></td>
  <td>
     <a href="editar.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
     <a href="excluir.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm"
        onclick="return confirm('Excluir usuarios')">Excluir</a>
    </td>
</tr>
<?php endforeach; ?>
 
</table>
 
<a href="cadastrar.php" class="btn btn-primary">Novo Cadastro</a>
 
 
</div>
</div>
</body>
</html>