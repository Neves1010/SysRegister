<?php
require __DIR__ . '/../config/auth.php';
exigirLogin($pdo);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Senha - Sysregister</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main>
        <h1>Sysregister</h1>
        <h2>Alterar Senha</h2>

        <div id="mensagem" class="mensagem" hidden></div>

        <form id="formAlterarSenha" action="processa_alterar_senha.php" method="POST">
            <?= csrfCampo() ?>
            <label for="senhaAtual">Senha atual:</label>
            <input type="password" id="senhaAtual" name="senhaAtual" required>

            <label for="novaSenha">Nova senha:</label>
            <input type="password" id="novaSenha" name="novaSenha" minlength="6" required>

            <label for="confirmarNovaSenha">Confirmar nova senha:</label>
            <input type="password" id="confirmarNovaSenha" name="confirmarNovaSenha" minlength="6" required>

            <button type="submit">Salvar nova senha</button>
        </form>

        <p><a href="perfil.php">Voltar ao perfil</a></p>
    </main>

    <script src="JavaScript/script.js"></script>
</body>
</html>
