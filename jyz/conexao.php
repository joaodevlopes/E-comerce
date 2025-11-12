<?php
    $hostname = "localhost";
    $user = "root";
    $password = "";
    $database = "jyz_store";
    $conexao = mysqli_connect($hostname, $user, $password, $database);

    if(!$conexao){
        echo "Falha na conexão, verifique o erro!!";
    }
?>