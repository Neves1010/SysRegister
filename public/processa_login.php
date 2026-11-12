<?php
session_start();
require __DIR__ . '/../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($email === '' || $senha === '') {
    header('Location: login.html?erro=campos_vazios');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, nome, perfil, senha, tentativas, bloqueado_ate FROM usuarios WHERE email = :email LIMIT 1");
    $stmt->bindValue(':email', $email);
    $stmt->execute();
    $usuario = $stmt->fetch();
} catch (PDOException $e) {
    header('Location: login.html?erro=erro_banco');
    exit;
}

// Conta bloqueada: verifica se o tempo de bloqueio ainda não passou
if ($usuario && $usuario['bloqueado_ate'] && strtotime($usuario['bloqueado_ate']) > time()) {
    header('Location: login.html?erro=conta_bloqueada');
    exit;
}

// Credenciais erradas (e-mail não existe ou senha não bate)
if (!$usuario || !password_verify($senha, $usuario['senha'])) {

    if ($usuario) {
        $tentativas = $usuario['tentativas'] + 1;

        if ($tentativas >= 5) {
            // 5ª tentativa errada: bloqueia por 15 minutos e zera o contador
            $stmt = $pdo->prepare("UPDATE usuarios SET tentativas = 0, bloqueado_ate = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE id = :id");
            $stmt->bindValue(':id', $usuario['id'], PDO::PARAM_INT);
            $stmt->execute();
        } else {
            // Ainda não chegou ao limite: só soma mais uma tentativa
            $stmt = $pdo->prepare("UPDATE usuarios SET tentativas = :t WHERE id = :id");
            $stmt->bindValue(':t', $tentativas, PDO::PARAM_INT);
            $stmt->bindValue(':id', $usuario['id'], PDO::PARAM_INT);
            $stmt->execute();
        }
    }

    header('Location: login.html?erro=credenciais_invalidas');
    exit;
}

// Login certo: zera tentativas e bloqueio, por garantia
$stmt = $pdo->prepare("UPDATE usuarios SET tentativas = 0, bloqueado_ate = NULL WHERE id = :id");
$stmt->bindValue(':id', $usuario['id'], PDO::PARAM_INT);
$stmt->execute();

// Renova o ID da sessão (evita session fixation) e guarda o usuário
session_regenerate_id(true);
$_SESSION['usuario_id']   = $usuario['id'];
$_SESSION['usuario_nome'] = $usuario['nome'];

// Admin cai direto no painel; usuário comum vai para o perfil
header('Location: ' . ($usuario['perfil'] === 'admin' ? 'admin.php' : 'perfil.php'));
exit;
