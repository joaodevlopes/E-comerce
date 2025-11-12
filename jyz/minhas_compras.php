<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login_loja.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Buscar pedidos do usuário
$sql = "SELECT * FROM pedidos WHERE usuario_id = '$usuario_id' ORDER BY data_pedido DESC";
$consulta_pedidos = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Compras - JYZ Store</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>
    <!--NAVBAR (igual do index.php)-->
    <nav class="navbar">
        <div class="logo">
            <img src="img/logojyz.png" alt="logo">
        </div>

        <button class="menu-toggle" aria-label="Abrir menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul class="nav_itens">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#shop">Shop</a></li>
            <li><a href="index.php#about">About</a></li>
            <li><a href="index.php#contact">Contact</a></li>
            <li><a href="minhas_compras.php" class="active">Minhas Compras</a></li>
        </ul>

        <div class="icons">
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <div class="user-menu">
                    <span>Olá, <?php echo $_SESSION['usuario_nome']; ?></span>
                    <a href="logout.php" class="logout-btn">Sair</a>
                </div>
            <?php else: ?>
                <a href="login_loja.php" class="login-btn">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="compras-container">
        <h2>Minhas Compras</h2>

        <?php
        $total_pedidos = mysqli_num_rows($consulta_pedidos);

        if ($total_pedidos > 0):
            while ($pedido = mysqli_fetch_array($consulta_pedidos)):
                $pedido_id = $pedido['id'];
                $data_pedido = $pedido['data_pedido'];
                $total = $pedido['total'];
                $status = $pedido['status'];
        ?>
                <div class="pedido-card">
                    <div class="pedido-header">
                        <h3>Pedido #<?php echo $pedido_id; ?></h3>
                        <span class="pedido-status <?php echo $status; ?>">
                            <?php echo ucfirst($status); ?>
                        </span>
                    </div>
                    <div class="pedido-info">
                        <p>Data: <?php echo date('d/m/Y H:i', strtotime($data_pedido)); ?></p>
                        <p>Total: R$ <?php echo number_format($total, 2, ',', '.'); ?></p>
                    </div>

                    <?php
                    // Buscar itens deste pedido
                    $sql_itens = "SELECT * FROM pedido_itens WHERE pedido_id = '$pedido_id'";
                    $consulta_itens = mysqli_query($conexao, $sql_itens);
                    ?>

                    <div class="pedido-itens">
                        <h4>Itens do Pedido:</h4>
                        <?php while ($item = mysqli_fetch_array($consulta_itens)): ?>
                            <div class="item">
                                <span><?php echo $item['produto_nome']; ?></span>
                                <span>Tamanho: <?php echo $item['tamanho']; ?></span>
                                <span>Qtd: <?php echo $item['quantidade']; ?></span>
                                <span>R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="sem-compras">
                <p>Você ainda não fez nenhuma compra.</p>
                <a href="index.php#shop" class="btn">Ir para a loja</a>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>