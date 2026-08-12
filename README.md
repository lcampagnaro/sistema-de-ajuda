# Nexo Help — central de ajuda (portfólio)

Peça de portfólio: hub de documentação multi-produto em PHP, com login por perfil, busca no conteúdo e layout responsivo.

A interface reaproveita a arquitetura visual de um projeto real de central de ajuda. **Marca, textos, produtos e autenticação são fictícios.** Não há prints, APIs, preços nem processos de nenhuma empresa.

## Como rodar

Pasta no XAMPP:

```
http://localhost/plac/ajuda-portfolio/
```

Contas da demo:

| Usuário   | Senha | O que vê                         |
|-----------|-------|----------------------------------|
| `admin`   | `demo`| Hub completo (Log, Pay, ID, Energy) |
| `operador`| `demo`| Só o Nexo Log (visão reduzida)   |

## O que este projeto mostra

- Hub de produtos com card ativo / em breve / bloqueado por perfil
- Sessão PHP, `password_verify`, regeneração de id e allowlist de redirect
- Documentação com índice sticky, busca com highlight, steps, tabelas e alertas
- CSS com design tokens, hero, drawer mobile e preferência `prefers-reduced-motion`

## O que foi deixado de fora de propósito

- Login corporativo, reCAPTCHA, MD5 e banco de produção
- Logos, prints e copy de produto real
- Token de API / Langflow
- Bypass de desenvolvimento por `Host: localhost`

## Publicar no GitHub

Esta pasta está **dentro** do repositório da empresa. Para o portfólio, copie-a para um repositório **novo**, só com estes arquivos:

```bash
cp -r ajuda-portfolio ~/projetos/nexo-help
cd ~/projetos/nexo-help
git init
git add .
git commit -m "Central de ajuda multi-produto em PHP"
```

Não faça push deste folder no remoto da empresa.
