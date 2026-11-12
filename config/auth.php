<?php
// Funções de autenticação/autorização compartilhadas pelas páginas protegidas.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/conexao.php';

// Devolve os dados ATUAIS do usuário logado (lidos do banco, não da sessão)
function usuarioAtual(PDO $pdo): ?array
{
    if (!isset($_SESSION['usuario_id'])) {
        return null;
    }
    $stmt = $pdo->prepare("SELECT id, nome, email, perfil FROM usuarios WHERE id = :id LIMIT 1");
    $stmt->bindValue(':id', $_SESSION['usuario_id'], PDO::PARAM_INT);
    $stmt->execute();
    $u = $stmt->fetch();
    return $u ?: null;
}

function exigirLogin(PDO $pdo): array
{
    $u = usuarioAtual($pdo);
    if (!$u) {
        $_SESSION = [];
        session_destroy();
        header('Location: login.html');
        exit;
    }
    return $u;
}

function exigirAdmin(PDO $pdo): array
{
    $u = exigirLogin($pdo);
    if ($u['perfil'] !== 'admin') {
        http_response_code(403);
        header('Location: perfil.php?erro=acesso_negado');
        exit;
    }
    return $u;
}

// CSRF: token por sessão, conferido em toda ação que altera dados
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfCampo(): string
{
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrfToken()) . '">';
}

function csrfConferir(string $volta = 'admin.php'): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals($_SESSION['csrf'] ?? '', $enviado)) {
        header('Location: ' . $volta . '?erro=csrf');
        exit;
    }
}

function totalAdmins(PDO $pdo): int
{
    return (int) $pdo->query("SELECT COUNT(*) FROM usuarios WHERE perfil = 'admin'")->fetchColumn();
}
