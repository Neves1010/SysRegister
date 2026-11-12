<?php
require __DIR__ . '/../config/auth.php';
$admin = exigirAdmin($pdo);

// Com ?id= → editar; sem → criar
$editando = isset($_GET['id']);
$alvo = ['id' => '', 'nome' => '', 'email' => '', 'perfil' => 'user'];

if ($editando) {
    $stmt = $pdo->prepare("SELECT id, nome, email, perfil FROM usuarios WHERE id = :id LIMIT 1");
    $stmt->bindValue(':id', (int) $_GET['id'], PDO::PARAM_INT);
    $stmt->execute();
    $alvo = $stmt->fetch();
    if (!$alvo) {
        header('Location: admin.php?erro=usuario_inexistente');
        exit;
    }
}
$titulo = $editando ? 'Editar conta' : 'Nova conta';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?> - SysRegister</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main>
        <h1>Sysregister</h1>
        <h2><?= $titulo ?></h2>

        <div id="mensagem" class="mensagem" hidden></div>

        <form action="admin_salvar.php" method="POST">
            <?= csrfCampo() ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $alvo['id']) ?>">

            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($alvo['nome']) ?>" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($alvo['email']) ?>" required>

            <label for="perfil">Perfil:</label>
            <select id="perfil" name="perfil">
                <option value="user"  <?= $alvo['perfil'] === 'user'  ? 'selected' : '' ?>>Usuário</option>
                <option value="admin" <?= $alvo['perfil'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>

            <label for="senha"><?= $editando ? 'Nova senha (deixe em branco para manter):' : 'Senha:' ?></label>
            <input type="password" id="senha" name="senha" minlength="6" <?= $editando ? '' : 'required' ?>>

            <button type="submit"><?= $editando ? 'Salvar alterações' : 'Criar conta' ?></button>
        </form>

        <p><a href="admin.php">Voltar ao painel</a></p>
    </main>

    <script src="JavaScript/script.js"></script>
</body>
</html>
