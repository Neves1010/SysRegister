"""
Script de teste de brute force.

"""

import requests
import time

URL = "http://localhost/SysRegister/public/processa_login.php"
EMAIL = "teste@teste.com"


SENHAS = [
    "123456",
    "senha123",
    "qwerty",
    "admin123",
    "12345678",
    "teste123",
    "password",
]

print(f"Testando login para: {EMAIL}\n")

for i, senha in enumerate(SENHAS, start=1):
    resposta = requests.post(
        URL,
        data={"email": EMAIL, "senha": senha},
        allow_redirects=False  
    )

    destino = resposta.headers.get("Location", "(sem redirecionamento)")
    print(f"Tentativa {i}: senha='{senha}' -> {destino}")

    if "perfil.php" in destino:
        print(f"\n>>> Login bem-sucedido com a senha: {senha}")
        break
    elif "conta_bloqueada" in destino:
        print("\n>>> Conta bloqueada pelo sistema. O limite de tentativas funcionou.")
        break

    time.sleep(0.5)  
