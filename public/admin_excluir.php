<?php
require __DIR__ . '/../config/auth.php';
$admin = exigirAdmin($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}
csrfConferir();

$id = (int) ($_POST['id'] ?? 0);

if ($id === (int) $admin['id']) {
    header('Location: admin.php?erro=excluir_si_mesmo');
    exit;
}

$stmt = $pdo->prepare("SELECT perfil FROM usuarios WHERE id = :id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$alvo = $stmt->fetch();

if (!$alvo) {
    header('Location: admin.php?erro=usuario_inexistente');
    exit;
}
if ($alvo['perfil'] === 'admin' && totalAdmins($pdo) <= 1) {
    header('Location: admin.php?erro=ultimo_admin');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

header('Location: admin.php?ok=excluido');
exit;
