<?php
require __DIR__ . '/../config/auth.php';
$admin = exigirAdmin($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}
csrfConferir();

$id     = (int) ($_POST['id'] ?? 0);
$nome   = trim($_POST['nome'] ?? '');
$email  = trim($_POST['email'] ?? '');
$perfil = $_POST['perfil'] ?? 'user';
$senha  = $_POST['senha'] ?? '';

$editando = $id > 0;
$volta = 'admin_form.php' . ($editando ? '?id=' . $id . '&' : '?');

if ($nome === '' || $email === '' || ($senha === '' && !$editando)) {
    header('Location: ' . $volta . 'erro=campos_vazios');
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ' . $volta . 'erro=email_invalido');
    exit;
}
if ($senha !== '' && strlen($senha) < 6) {
    header('Location: ' . $volta . 'erro=senha_curta');
    exit;
}
if (!in_array($perfil, ['user', 'admin'], true)) {
    $perfil = 'user';
}

try {
    if ($editando) {
        $stmt = $pdo->prepare("SELECT perfil FROM usuarios WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $atual = $stmt->fetch();
        if (!$atual) {
            header('Location: admin.php?erro=usuario_inexistente');
            exit;
        }

        // Não deixa o sistema ficar sem nenhum administrador
        if ($atual['perfil'] === 'admin' && $perfil !== 'admin' && totalAdmins($pdo) <= 1) {
            header('Location: ' . $volta . 'erro=ultimo_admin');
            exit;
        }

        $sql = "UPDATE usuarios SET nome = :nome, email = :email, perfil = :perfil";
        if ($senha !== '') {
            // Trocar a senha também zera tentativas e bloqueio (serve como "desbloquear")
            $sql .= ", senha = :senha, tentativas = 0, bloqueado_ate = NULL";
        }
        $sql .= " WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':perfil', $perfil);
        if ($senha !== '') {
            $stmt->bindValue(':senha', password_hash($senha, PASSWORD_DEFAULT));
        }
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: admin.php?ok=atualizado');
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO usuarios (nome, email, senha, perfil) VALUES (:nome, :email, :senha, :perfil)"
        );
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':senha', password_hash($senha, PASSWORD_DEFAULT));
        $stmt->bindValue(':perfil', $perfil);
        $stmt->execute();

        header('Location: admin.php?ok=criado');
    }
    exit;
} catch (PDOException $e) {
    // 23000 = e-mail duplicado (UNIQUE)
    $erro = $e->getCode() == 23000 ? 'email_duplicado' : 'erro_banco';
    header('Location: ' . $volta . 'erro=' . $erro);
    exit;
}
