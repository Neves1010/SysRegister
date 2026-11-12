"""
Script de teste de FORCA BRUTA PURA (gera combinacoes, sem dicionario).

Tenta senhas comecando com 6 caracteres e aumentando ate 20,
letra por letra, sem nenhuma inteligencia.

USO: somente contra o seu proprio sistema em localhost,
com um usuario de teste criado por voce.
"""

import requests
import time
import itertools
import string

URL = "http://localhost/SysRegister/public/processa_login.php"
EMAIL = "teste@teste.com"

SENHA_CERTA = "teste123"  # so para referencia no print final

LETRAS = string.ascii_lowercase
TAMANHO_MIN = 6
TAMANHO_MAX = 20
LIMITE_TENTATIVAS = 100


def gerador_senhas():
    """Gera senhas comecando com 6 letras, depois 7, depois 8... ate 20."""
    for tamanho in range(TAMANHO_MIN, TAMANHO_MAX + 1):
        for combinacao in itertools.product(LETRAS, repeat=tamanho):
            yield "".join(combinacao)


print(f"Testando login para: {EMAIL}")
print(f"Gerando senhas de {TAMANHO_MIN} a {TAMANHO_MAX} caracteres (aaaaaa, aaaaab, ...), ate {LIMITE_TENTATIVAS} tentativas.\n")

tentativa = 0
for senha in gerador_senhas():
    tentativa += 1
    if tentativa > LIMITE_TENTATIVAS:
        print(f"\nLimite de {LIMITE_TENTATIVAS} tentativas atingido. Parando o script.")
        break

    resposta = requests.post(
        URL,
        data={"email": EMAIL, "senha": senha},
        allow_redirects=False
    )

    destino = resposta.headers.get("Location", "(sem redirecionamento)")
    print(f"Tentativa {tentativa}: senha='{senha}' -> {destino}")

    if "perfil.php" in destino:
        print(f"\n>>> Login bem-sucedido com a senha: {senha}")
        break
    elif "conta_bloqueada" in destino:
        print("\n>>> Conta bloqueada pelo sistema. O limite de tentativas funcionou.")
        print(f"    (a senha certa era '{SENHA_CERTA}', que esse gerador nem chegaria perto de tentar)")
        break

    time.sleep(0.3)