<?php
require 'conexao.php';
$id = $_POST['id'];
$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$valorCompra = trim($_POST['valorcompra']);
$valorVenda = trim($_POST['valorvenda']);
if ($nome == '' || $email == '') {
    die("Preencha tudo.");
}
$sql = "UPDATE usuarios SET nome = :nome, email = :email, valorcompra = :valorcompra, valorvenda = :valorvenda WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ':nome' => $nome,
    ':email' => $email,
    ':valorcompra' => $valorCompra,
    ':valorvenda' => $valorVenda,
    ':id' => $id
]);
header("Location: index.php");
exit;