<?php
require __DIR__ . '/../config/auth.php';

// Página inicial: admin → painel, usuário → perfil, visitante → login
$u = usuarioAtual($pdo);
if ($u) {
    header('Location: ' . ($u['perfil'] === 'admin' ? 'admin.php' : 'perfil.php'));
} else {
    header('Location: login.html');
}
exit;
