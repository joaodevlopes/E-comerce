<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    echo "logado";
} else {
    echo "nao_logado";
}
