# SysRegister

Sistema de cadastro, login e perfil de usuário feito com **HTML, CSS, JavaScript, PHP e MySQL**, rodando em ambiente local via **XAMPP** (Apache + MySQL).

## Tecnologias

| Camada | Tecnologia | Papel |
|---|---|---|
| Estrutura | HTML | Telas de cadastro, login e perfil |
| Estilo | CSS | Aparência das páginas |
| Interatividade | JavaScript | Mensagens de erro/sucesso e validações no navegador |
| Lógica e segurança | PHP (PDO) | Validação, hash de senha, controle de sessão |
| Dados | MySQL | Armazenamento dos usuários |

## Estrutura de pastas

```
SysRegister/
├── README.md
├── .gitignore
├── ataques script/              # scripts de teste de brute force/dicionário (uso acadêmico, só em localhost)
├── banco.sql                    # cria o banco, a tabela e a conta admin inicial
├── migracao.sql                 # atualiza um banco antigo (colunas novas)
├── config/
│   ├── conexao.php              # conexão com o MySQL (PDO)
│   └── auth.php                 # sessão, permissões (admin) e proteção CSRF
└── public/
    ├── index.php                # redireciona para login ou perfil
    ├── cadastro.html
    ├── login.html
    ├── perfil.php                # protegido por sessão
    ├── alterar_senha.php         # protegido por sessão
    ├── admin.php                 # painel admin: lista todas as contas
    ├── admin_form.php            # criar / editar conta
    ├── admin_salvar.php          # grava criação / edição
    ├── admin_excluir.php         # exclui conta
    ├── processa_cadastro.php
    ├── processa_login.php
    ├── processa_alterar_senha.php
    ├── logout.php
    ├── css/style.css
    └── JavaScript/script.js
```

## Instalação

1. Instale o [XAMPP](https://www.apachefriends.org/) e ligue os módulos **Apache** e **MySQL** no painel de controle.
2. Copie a pasta `SysRegister` para dentro de `C:\xampp\htdocs\`.
3. Abra `http://localhost/phpmyadmin`, crie uma nova consulta SQL e rode o conteúdo de `banco.sql`.
   - Se você **já tinha o banco criado** com a versão antiga, rode `migracao.sql` em vez disso (adiciona as colunas `perfil`, `tentativas` e `bloqueado_ate`).
4. Acesse `http://localhost/SysRegister/public/cadastro.html` para começar a usar.

**Conta admin inicial:** `admin@sysregister.local` / `admin123`. Troque a senha no primeiro acesso em *Alterar senha*.

Por padrão, `config/conexao.php` usa usuário `root` e senha vazia, que é o padrão do XAMPP. Se o seu MySQL tiver senha, ajuste esse arquivo.

## Funcionalidades

- **Cadastro de usuário**, com validação de e-mail, tamanho mínimo de senha e confirmação de senha.
- **Login**, com verificação de credenciais e abertura de sessão.
- **Perfil**, mostrando os dados do usuário logado, protegido contra acesso sem login.
- **Alterar senha**, pedindo a senha atual antes de permitir a troca.
- **Logout**, encerrando a sessão.
- **Painel admin (CRUD)**: ao logar como administrador, aparece o painel com todas as contas. Dá para **criar**, **listar**, **editar** (nome, e-mail, perfil e redefinir senha) e **excluir** contas. Redefinir a senha de uma conta também desbloqueia ela.
- **Perfis**: `user` e `admin`. Páginas do painel checam o perfil no banco a cada requisição.

## Segurança implementada

| Proteção | Como é feita |
|---|---|
| Senhas no banco | Nunca são salvas em texto puro; usa `password_hash` / `password_verify` (bcrypt com salt) |
| SQL Injection | Todas as consultas usam **prepared statements** via PDO |
| XSS | Dados do usuário são impressos com `htmlspecialchars` |
| Acesso indevido | `perfil.php` e `alterar_senha.php` conferem a sessão antes de exibir qualquer dado |
| Session fixation | `session_regenerate_id(true)` é chamado após login bem-sucedido |
| Enumeração de usuários | Login mostra a mesma mensagem de erro para e-mail inexistente e senha errada |
| E-mail duplicado | Restrição `UNIQUE` na coluna `email` da tabela |
| Controle de acesso | Páginas `admin_*` exigem perfil `admin` (verificado no banco, não só na sessão) |
| CSRF | Token por sessão em todo POST que altera dados (admin e troca de senha) |
| Integridade do admin | Não permite excluir a própria conta nem remover/rebaixar o último administrador |
| **Brute force** | Após 5 tentativas de login erradas seguidas para o mesmo e-mail, a conta fica bloqueada por 15 minutos (colunas `tentativas` e `bloqueado_ate`) |

## Testes de segurança realizados

- **SQL Injection:** tentativa de cadastro/login com payloads como `' OR 1=1 --` foi tratada como texto comum, sem efeito no banco.
- **Brute force:** scripts em Python (pasta `ataques script/`: `ataque bruteforce.py` e `ataque dicionario.py`) simulando várias tentativas de login seguidas, confirmando que o sistema bloqueia a conta após a 5ª tentativa errada.

## Limitações conhecidas

Pontos que o projeto ainda não cobre

- Sem recuperação de senha ("esqueci minha senha").
- Sem log de auditoria das tentativas de login.
- Roda em HTTP local, sem HTTPS.

> ⚠️ Os scripts em `ataques script/` foram feitos para testar o **próprio** projeto em ambiente local. Não use contra sistemas de terceiros.

## Autores

Tiago Neves, Gustavo Santos

Projeto acadêmico desenvolvido em dupla, usando XAMPP (Apache + MySQL) como ambiente local.
