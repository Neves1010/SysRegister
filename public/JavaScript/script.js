// Mensagens vindas do PHP pela URL (?erro=... ou outros parâmetros de sucesso)
const mensagens = {
    sucesso: 'Cadastro realizado com sucesso! Faça login.',
    campos_vazios: 'Preencha todos os campos.',
    email_invalido: 'Digite um e-mail válido.',
    senha_curta: 'A senha deve ter pelo menos 6 caracteres.',
    senhas_diferentes: 'As senhas digitadas não coincidem.',
    email_duplicado: 'Este e-mail já está cadastrado.',
    credenciais_invalidas: 'E-mail ou senha incorretos.',
    conta_bloqueada: 'Muitas tentativas erradas. Tente novamente em alguns minutos.',
    erro_banco: 'Erro no servidor. Tente novamente mais tarde.',
    senha_atual_incorreta: 'A senha atual digitada está incorreta.',
    senha_igual: 'A nova senha não pode ser igual à senha atual.',
    acesso_negado: 'Você não tem permissão para acessar essa página.',
    csrf: 'Sessão expirada ou requisição inválida. Tente novamente.',
    usuario_inexistente: 'Usuário não encontrado.',
    ultimo_admin: 'Não é possível remover o último administrador.',
    excluir_si_mesmo: 'Você não pode excluir a sua própria conta.'
};

const mensagensOk = {
    criado: 'Conta criada com sucesso!',
    atualizado: 'Conta atualizada com sucesso!',
    excluido: 'Conta excluída com sucesso!'
};

function mostrarMensagem(texto, tipo) {
    const caixa = document.getElementById('mensagem');
    if (!caixa) return;
    caixa.textContent = texto;
    caixa.className = 'mensagem ' + tipo;
    caixa.hidden = false;
}

const params = new URLSearchParams(window.location.search);

if (params.get('cadastro') === 'sucesso') {
    mostrarMensagem(mensagens.sucesso, 'sucesso');
} else if (params.get('senha') === 'alterada') {
    mostrarMensagem('Senha alterada com sucesso!', 'sucesso');
} else if (params.has('ok')) {
    mostrarMensagem(mensagensOk[params.get('ok')] || 'Operação concluída.', 'sucesso');
} else if (params.has('erro')) {
    const texto = mensagens[params.get('erro')] || 'Ocorreu um erro inesperado.';
    mostrarMensagem(texto, 'erro');
}

// Validação no navegador: senhas iguais antes de enviar o cadastro
const formCadastro = document.getElementById('formCadastro');
if (formCadastro) {
    formCadastro.addEventListener('submit', function (e) {
        const senha = document.getElementById('senha').value;
        const confirmar = document.getElementById('confirmarSenha').value;
        if (senha !== confirmar) {
            e.preventDefault();
            mostrarMensagem(mensagens.senhas_diferentes, 'erro');
        }
    });
}

// Validação no navegador: nova senha e confirmação iguais
const formAlterarSenha = document.getElementById('formAlterarSenha');
if (formAlterarSenha) {
    formAlterarSenha.addEventListener('submit', function (e) {
        const nova = document.getElementById('novaSenha').value;
        const confirmar = document.getElementById('confirmarNovaSenha').value;
        if (nova !== confirmar) {
            e.preventDefault();
            mostrarMensagem(mensagens.senhas_diferentes, 'erro');
        }
    });
}
