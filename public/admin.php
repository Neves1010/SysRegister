<?php
require __DIR__ . '/../config/auth.php';
$admin = exigirAdmin($pdo);

$usuarios = $pdo->query(
    "SELECT id, nome, email, perfil, criado_em, bloqueado_ate FROM usuarios ORDER BY id"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - SysRegister</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="conteiner-admin">
        <div class="topo-admin">
            <div>
                <h2>Painel do Administrador</h2>
                <p class="subtitulo">Logado como <?= htmlspecialchars($admin['nome']) ?> · <?= count($usuarios) ?> conta(s)</p>
            </div>
            <div class="acoes-topo">
                <a href="admin_form.php" class="botao-secundario">+ Nova conta</a>
                <a href="perfil.php" class="botao-secundario">Meu perfil</a>
                <form action="logout.php" method="POST">
                    <button type="submit" class="botao-perigo">Sair</button>
                </form>
            </div>
        </div>

        <div id="mensagem" class="mensagem" hidden></div>

        <div class="tabela-wrap">
            <table class="tabela-usuarios">
                <thead>
                    <tr>
                        <th>ID</th><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Criado em</th><th>Status</th><th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <?php
                        $bloqueado = $u['bloqueado_ate'] && strtotime($u['bloqueado_ate']) > time();
                        $ehEu = (int) $u['id'] === (int) $admin['id'];
                    ?>
                    <tr>
                        <td><?= (int) $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nome']) ?><?= $ehEu ? ' <small>(você)</small>' : '' ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><span class="selo selo-<?= $u['perfil'] ?>"><?= $u['perfil'] ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($u['criado_em'])) ?></td>
                        <td><?= $bloqueado ? 'Bloqueada' : 'Ativa' ?></td>
                        <td class="acoes-linha">
                            <a href="admin_form.php?id=<?= (int) $u['id'] ?>">Editar</a>
                            <?php if (!$ehEu): ?>
                            <form action="admin_excluir.php" method="POST"
                                  onsubmit="return confirm('Excluir a conta de <?= htmlspecialchars(addslashes($u['nome']), ENT_QUOTES) ?>? Essa ação não pode ser desfeita.');">
                                <?= csrfCampo() ?>
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button type="submit" class="link-perigo">Excluir</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="JavaScript/script.js"></script>
</body>
</html>
