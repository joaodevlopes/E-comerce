<?php
session_start();
include_once("conexao.php");

if ($_POST) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT id, nome FROM usuarios WHERE email = '$email' AND senha = '$senha'";
    $consulta = mysqli_query($conexao, $sql);
    $registros = mysqli_num_rows($consulta);

    if ($registros == 1) {
        $dados = mysqli_fetch_array($consulta);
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
        $erro = "E-mail ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login - JYZ Store</title>
    <style>
        .login-options {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .login-options .btn {
            flex: 1;
            text-align: center;
            padding: 12px;
        }

        .cadastro-btn {
            background: linear-gradient(135deg, #27ae60, #2ecc71) !important;
        }

        .login-info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #2196f3;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-form">
            <h2>Entre na sua conta</h2>

            <?php if (isset($_GET['from_cart'])): ?>
                <div class="login-info">
                    <strong>💡 Você precisa estar logado para comprar!</strong>
                    <p>Faça login ou cadastre-se para continuar com suas compras.</p>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['sucesso'])): ?>
                <div class="sucesso">Cadastro realizado com sucesso! Faça login.</div>
            <?php endif; ?>

            <?php if (isset($erro)): ?>
                <div class="erro"><?php echo $erro; ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <input type="email" name="email" class="campo" placeholder="E-mail" required autofocus>
                <input type="password" name="senha" class="campo" placeholder="Senha" required>
                <input type="submit" value="Entrar" class="btn">
            </form>

            <div class="login-options">
                <a href="cadastro_loja.php<?php echo isset($_GET['from_cart']) ? '?from_cart=1' : ''; ?>" class="btn cadastro-btn">
                    Criar Conta
                </a>
            </div>

            <p style="text-align: center; margin-top: 15px;">
                <a href="index.php" style="color: var(--accent-color);">← Voltar para a loja</a>
            </p>
        </div>
    </div>
</body>

</html>