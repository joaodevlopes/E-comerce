<?php
session_start();
include_once("conexao.php");

if ($_POST) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];

    // Verificar se email já existe
    $sql_verifica = "SELECT id FROM usuarios WHERE email = '$email'";
    $consulta_verifica = mysqli_query($conexao, $sql_verifica);

    if (mysqli_num_rows($consulta_verifica) > 0) {
        $erro = "Este e-mail já está cadastrado!";
    } else {
        $sql = "INSERT INTO usuarios (nome, email, senha, telefone, endereco) 
                    VALUES ('$nome', '$email', '$senha', '$telefone', '$endereco')";
        $salvar = mysqli_query($conexao, $sql);

        $linhas = mysqli_affected_rows($conexao);

        if ($linhas == 1) {
            // Logar automaticamente após cadastro
            $sql_login = "SELECT id, nome FROM usuarios WHERE email = '$email' AND senha = '$senha'";
            $consulta_login = mysqli_query($conexao, $sql_login);
            $dados = mysqli_fetch_array($consulta_login);

            $_SESSION['usuario_id'] = $dados['id'];
            $_SESSION['usuario_nome'] = $dados['nome'];

            // Verificar se veio do carrinho
            if (isset($_GET['from_cart']) && $_GET['from_cart'] == '1') {
                header("Location: index.php#shop");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $erro = "Erro ao cadastrar! Tente novamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro - JYZ Store</title>
    <style>
        .cadastro-info {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #4caf50;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-form">
            <h2>Crie sua conta</h2>

            <?php if (isset($_GET['from_cart'])): ?>
                <div class="cadastro-info">
                    <strong>🎉 Quase lá!</strong>
                    <p>Crie sua conta para finalizar suas compras e acompanhar seus pedidos.</p>
                </div>
            <?php endif; ?>

            <?php if (isset($erro)): ?>
                <div class="erro"><?php echo $erro; ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <input type="text" name="nome" class="campo" placeholder="Nome completo" required autofocus>
                <input type="email" name="email" class="campo" placeholder="E-mail" required>
                <input type="password" name="senha" class="campo" placeholder="Senha" required>
                <input type="tel" name="telefone" class="campo" placeholder="Telefone">
                <textarea name="endereco" class="campo" placeholder="Endereço completo" rows="3"></textarea>
                <input type="submit" value="Cadastrar" class="btn">
            </form>

            <p style="text-align: center; margin-top: 15px;">
                Já tem conta? <a href="login_loja.php<?php echo isset($_GET['from_cart']) ? '?from_cart=1' : ''; ?>">Faça login</a>
            </p>

            <p style="text-align: center; margin-top: 10px;">
                <a href="index.php" style="color: var(--accent-color);">← Voltar para a loja</a>
            </p>
        </div>
    </div>
</body>

</html>