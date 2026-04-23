<?php
require 'conexao.php';
 
$id = $_GET['id'] ?? 0;
 
$sql = "DELETE FROM usuarios WHERE id = :id";
 
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
 
header("Location: index.php");
exit;