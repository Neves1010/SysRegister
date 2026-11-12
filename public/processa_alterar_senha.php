<?php
require __DIR__ . '/../config/auth.php';
exigirLogin($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: alterar_senha.php');
    exit;
}

csrfConferir('alterar_senha.php');

$senhaAtual         = $_POST['senhaAtual'] ?? '';
$novaSenha          = $_POST['novaSenha'] ?? '';
$confirmarNovaSenha = $_POST['confirmarNovaSenha'] ?? '';

if ($senhaAtual === '' || $novaSenha === '' || $confirmarNovaSenha === '') {
    header('Location: alterar_senha.php?erro=campos_vazios');
    exit;
}

if (strlen($novaSenha) < 6) {
    header('Location: alterar_senha.php?erro=senha_curta');
    exit;
}

if ($novaSenha !== $confirmarNovaSenha) {
    header('Location: alterar_senha.php?erro=senhas_diferentes');
    exit;
}

// Busca o hash atual do usuário logado
$stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id = :id LIMIT 1");
$stmt->bindValue(':id', $_SESSION['usuario_id'], PDO::PARAM_INT);
$stmt->execute();
$usuario = $stmt->fetch();

if (!$usuario) {
    session_destroy();
    header('Location: login.html');
    exit;
}

// Confere se a senha atual digitada bate com o hash salvo
if (!password_verify($senhaAtual, $usuario['senha'])) {
    header('Location: alterar_senha.php?erro=senha_atual_incorreta');
    exit;
}

// Impede trocar para a mesma senha que já tinha
if (password_verify($novaSenha, $usuario['senha'])) {
    header('Location: alterar_senha.php?erro=senha_igual');
    exit;
}

// Tudo certo: gera o novo hash e grava
$novoHash = password_hash($novaSenha, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE usuarios SET senha = :senha WHERE id = :id");
$stmt->bindValue(':senha', $novoHash);
$stmt->bindValue(':id', $_SESSION['usuario_id'], PDO::PARAM_INT);
$stmt->execute();

// Renova o ID da sessão após mudança de credencial
session_regenerate_id(true);

header('Location: perfil.php?senha=alterada');
exit;
