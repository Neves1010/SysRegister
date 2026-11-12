<?php
require __DIR__ . '/../config/auth.php';
$usuario = exigirLogin($pdo);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - SysRegister</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="conteiner-perfil">
        <h2>Meu Perfil</h2>
        <p class="subtitulo">Informações da sua conta no SysRegister</p>

        <div id="mensagem" class="mensagem" hidden></div>

        <div class="informacoes-perfil">
            <div class="grupo-informacao">
                <label>Nome de usuário:</label>
                <span id="nome-usuario"><?= htmlspecialchars($usuario['nome']) ?></span>
            </div>

            <div class="grupo-informacao">
                <label>E-mail:</label>
                <span id="email-usuario"><?= htmlspecialchars($usuario['email']) ?></span>
            </div>

            <div class="grupo-informacao">
                <label>Perfil:</label>
                <span><?= $usuario['perfil'] === 'admin' ? 'Administrador' : 'Usuário' ?></span>
            </div>

            <div class="grupo-informacao">
                <label>Status da conta:</label>
                <span id="status-ativo">Ativo</span>
            </div>
        </div>

        <div class="acoes-perfil">
            <?php if ($usuario['perfil'] === 'admin'): ?>
                <a href="admin.php" class="botao-secundario">Painel admin</a>
            <?php endif; ?>
            <a href="alterar_senha.php" class="botao-secundario">Alterar senha</a>
            <form action="logout.php" method="POST">
                <button type="submit" id="botao-sair" class="botao-perigo">Sair da conta</button>
            </form>
        </div>
    </div>

    <script src="JavaScript/script.js"></script>
</body>
</html>
