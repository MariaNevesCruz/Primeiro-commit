<?php
session_start();
if (isset($_SESSION['user'])){
    echo "Bem vinda, " . $_SESSION['user'] . "!";
}else{
echo "Usuário não encontrado.";
}
