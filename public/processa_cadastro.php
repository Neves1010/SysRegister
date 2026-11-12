<?php
require __DIR__ . '/../config/conexao.php';

// Só aceita acesso via formulário (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.html');
    exit;
}

$nome           = trim($_POST['nome'] ?? '');
$email          = trim($_POST['email'] ?? '');
$senha          = $_POST['senha'] ?? '';
$confirmarSenha = $_POST['confirmarSenha'] ?? '';

// Validações
if ($nome === '' || $email === '' || $senha === '' || $confirmarSenha === '') {
    header('Location: cadastro.html?erro=campos_vazios');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: cadastro.html?erro=email_invalido');
    exit;
}

if (strlen($senha) < 6) {
    header('Location: cadastro.html?erro=senha_curta');
    exit;
}

if ($senha !== $confirmarSenha) {
    header('Location: cadastro.html?erro=senhas_diferentes');
    exit;
}

// Criptografa a senha antes de gravar
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)");
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':senha', $senhaHash);
    $stmt->execute();

    header('Location: login.html?cadastro=sucesso');
    exit;

} catch (PDOException $e) {
    // 23000 = violação de UNIQUE (e-mail já existe)
    if ($e->getCode() == 23000) {
        header('Location: cadastro.html?erro=email_duplicado');
    } else {
        header('Location: cadastro.html?erro=erro_banco');
    }
    exit;
}
