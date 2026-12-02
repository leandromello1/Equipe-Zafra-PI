<?php

// Inicia a sessão caso ainda não esteja iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o usuário está logado
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php?controle=UsuarioController&metodo=login");
    exit();
}

// Verifica se o tipo de usuário é permitido
if (isset($tipoPermitido) && ($_SESSION["tipo_usuario"] ?? "") !== $tipoPermitido) {
    http_response_code(403);
    die("Acesso negado! Você não tem permissão para acessar esta página.");
}

// Verifica se a página exige permissão de administrador
if (!empty($exigeAdmin) && empty($_SESSION["admin"])) {
    http_response_code(403);
    die("Acesso negado! Apenas administradores podem acessar esta página.");
}

?>