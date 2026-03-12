<?php
// 1. Importar das pastas corretas
require_once __DIR__ . '/models/User.php';        // Entra na pasta 'models'
require_once __DIR__ . '/controllers/AuthController.php'; // Entra na pasta 'controllers'

$mensagem = "";

// 2. Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new AuthController();
    $mensagem = $controller->login($_POST);
}

// 3. Decidir qual View mostrar (também dentro da pasta 'views')
if ($mensagem === "Bem-vindo, João!" || $mensagem === "Bem-vindo, Maria!") {
    include __DIR__ . '/views/welcome.php';
} else {
    include __DIR__ . '/views/login.php';
}