
<?php
$nome = $_POST['nome']?? '';
$email = $_POST['email']?? '';
$valorCompra = $_POST['valorcompra']?? '';
 
//validação simples
if(empty($nome) || empty($email) || empty ($valorCompra)){
    echo "preencha todos os campos!";
    exit;
}
 
$valorVenda = $valorCompra * 1.4;
?>
 
<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body class="bg-light">
    <div class="container mt-5">
        <div class ="card p-4 shadow">
            <h3 class="mb-3">confirme seus dados</h3>
 
            <p><strong>Nome:</strong> <?php echo $nome; ?></p>
            <p><strong>Email:</strong> <?php echo $email; ?></p>
            <p><strong>Valor de Compra:</strong> R$ <?php echo number_format($valorCompra,2,',', ',');?></p>
            <p><strong>Valor de Venda (40%):</strong> R$ <?php echo number_format($valorVenda,2,',', ',');?></p>
 
            <!-- botões -->
             <div class="d-flex gap-2 mt-3">
 
             <!-- FORM PARA SAlVAR -->
            <form action="salvar.php" method="POST">
            <input type="hidden" name="nome" value="<?php echo $nome; ?>">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="hidden" name="valorcompra" value="<?php echo $valorCompra; ?>">
            <input type="hidden" name="valorvenda" value="<?php echo $valorVenda; ?>">
 
            <button type="submit" class="btn btn-success">
            Cadastrar no Banco
            </button>
            </form>
 
        <!--voltar bto -->
    <form action="cadastrar.php" method="GET">
    <input type="hidden" name="nome" value="<?php echo $nome; ?> ">
    <input type="hidden" name="email" value="<?php echo $email; ?> ">
    <input type="hidden" name="valorcompra" value="<?php echo $valorCompra; ?>">
    <button type="submit" class="btn btn-warning">
        voltar alterar
    </button>
</form>
</div>
</div>
</div>
 
</body>
</html>

 