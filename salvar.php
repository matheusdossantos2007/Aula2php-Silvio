<?php
require 'conexao.php';
 

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("acesso invalido.");
}
 

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email']?? '');
$valorCompra = trim($_POST['valorcompra']?? '');
$ValorVenda = trim($_POST['valorvenda']?? '');
 
if ($nome === '' || $email === '' || $valorCompra === '' || $ValorVenda === ''){
    die("preencha todos os campos.");
}
// Validação
if (empty($nome) || empty($email) || empty($valorCompra) || empty($ValorVenda) ) {
    die("preencha todos os campos.");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("email invalido.");
}
if (strlen($nome) > 40 || strlen($email) > 40) {
    die("Dados muito longos.");
}
 
try{
    $sql = "INSERT INTO usuarios (nome, email,valorcompra,valorvenda) values (:nome, :email, :valorcompra, :valorvenda)";
    $stmt = $conn->prepare($sql);
 
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':valorcompra' => $valorCompra,
        ':valorvenda' => $ValorVenda
    ]);
 
    $sucesso = true;
}catch (PDOException $e){
    $sucesso = false;
    $erro = "Erro ao salvar no banco.";
}
?>
<!doctype html>
<html lang="pt-br">
 
  <head>
    <meta charset="utf-8">

    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="bg-light">
 
<div class="container mt-5">
    <div class="card p-4 shpdow text-center">
 
    <?php if($sucesso):?>
        <div class="alert alert-success">
            Cadastro realizado com sucesso!
        </div>
    <?php else:?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($erro); ?>
    </div>
    <?php endif; ?>
 
    <a href="index.php" class="btn btn-primary mt-3">Voltar</a>
 
    </div>
    </div>
    </body>
    </html>