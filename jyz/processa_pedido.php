<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['usuario_id'])) {
    echo "erro:usuario_nao_logado";
    exit;
}

if ($_POST) {
    $usuario_id = $_SESSION['usuario_id'];
    $itens_json = $_POST['itens'];
    $itens = json_decode($itens_json, true);

    // Calcular total
    $total = 0;
    foreach ($itens as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Inserir pedido
    $sql_pedido = "INSERT INTO pedidos (usuario_id, total) VALUES ('$usuario_id', '$total')";
    $salvar_pedido = mysqli_query($conexao, $sql_pedido);

    if ($salvar_pedido) {
        $pedido_id = mysqli_insert_id($conexao);

        // Inserir itens do pedido
        foreach ($itens as $item) {
            $produto_nome = $item['name'];
            $preco = $item['price'];
            $quantidade = $item['quantity'];
            $tamanho = $item['size'];

            $sql_item = "INSERT INTO pedido_itens (pedido_id, produto_nome, preco_unitario, quantidade, tamanho) 
                            VALUES ('$pedido_id', '$produto_nome', '$preco', '$quantidade', '$tamanho')";
            mysqli_query($conexao, $sql_item);
        }

        echo "sucesso:" . $pedido_id;
    } else {
        echo "erro:falha_ao_salvar";
    }
}
