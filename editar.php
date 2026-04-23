<?php
require 'conexao.php';
 
$id = $_GET['id'] ?? 0;
 
$sql = "SELECT * FROM usuarios WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
 
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
 
if (!$usuario) {
    die("Usuário não encontrado.");
}
?>
 
<!DOCTYPE html>
<html lang="pt-br">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
 
<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4 shadow">
 
            <h3>Editar usuário</h3>
 
            <form action="atualizar.php" method="POST">
                <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
 
                <div class="mb-3">
                    <label>Nome</label>
                    <input type="text" name="nome" class="form-control"
                        value="<?= htmlspecialchars($usuario['nome']) ?>">
                </div>
 
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($usuario['email']) ?>">
                </div>
 
                <div class="mb-3">
                    <label>Valor Compra</label>
                    <input type="valorcompra" name="valorcompra" class="form-control"
                        value="<?= htmlspecialchars($usuario['valorcompra']) ?>">
                </div>

                <div class="mb-3">
                    <label>Valor Venda</label>
                    <input type="valorvenda" name="valorvenda" class="form-control"
                        value="<?= htmlspecialchars($usuario['valorvenda']) ?>">
                </div>

                <button class="btn btn-success">Atualizar</button>
            </form>
 
        </div>
    </div>
</body>
 
</html>
 