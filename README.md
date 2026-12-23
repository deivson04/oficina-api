# Gestor Fácil API

API do **Gestor Fácil**, um sistema que estou desenvolvendo para ajudar prestadores de serviço a organizar clientes, veículos, ordens de serviço e garantias.

A ideia nasceu da dificuldade de um amigo mecânico para controlar os carros que chegavam na oficina, os orçamentos e as garantias que ficavam só no papel. Por isso, o primeiro foco do projeto é oficina mecânica. Depois, quero adaptar a mesma base para outros prestadores, como refrigeração e conserto de celular.

Este repositório é o back-end. O front-end em React fica em [oficina-front](https://github.com/deivson04/oficina-front).

## Status do projeto

O projeto está em desenvolvimento. Neste momento, a base de autenticação já está montada e estou fechando o fluxo de recuperação de senha antes de começar as tabelas principais do sistema: clientes, veículos, ordens de serviço, itens e garantias.

Prefiro deixar isso claro aqui porque o Gestor Fácil ainda não está pronto para produção. Ele está sendo construído por etapas, com o cuidado de não pular a parte de segurança só para a tela funcionar.

## Tecnologias

- PHP 8.3
- Laravel 13
- Laravel Sanctum para autenticação por token
- Eloquent ORM
- Banco de dados relacional configurado pelo `.env`
- Composer
- Docker e Docker Compose no ambiente de desenvolvimento

## O que já funciona

- Cadastro de usuário com validação
- Login com retorno de token do Sanctum
- Logout revogando o token atual
- Rota protegida para buscar o usuário logado
- Solicitação de recuperação de senha
- Redefinição de senha com token de recuperação
- Senhas e token de recuperação guardados com hash no banco

## Rotas atuais

| Método | Rota | Autenticação | Descrição |
| --- | --- | --- | --- |
| `POST` | `/api/register` | Não | Cadastra um novo usuário |
| `POST` | `/api/login` | Não | Faz login e retorna o token |
| `POST` | `/api/logout` | Sim | Encerra a sessão do token atual |
| `GET` | `/api/user` | Sim | Retorna o usuário autenticado |
| `POST` | `/api/forgot-password` | Não | Solicita a recuperação de senha |
| `POST` | `/api/reset-password` | Não | Redefine a senha usando o token recebido |

## Decisões que tomei no projeto

Algumas decisões que venho seguindo para manter o código simples e seguro:

- A API responde em JSON e o React consome essas rotas.
- O token de recuperação não fica guardado em texto puro no banco. Guardo somente o hash dele.
- A resposta da recuperação de senha é genérica, para não entregar se um e-mail está cadastrado ou não.
- A validação importante fica no Laravel. O front-end ajuda o usuário, mas quem decide é o servidor.
- Quero manter o código direto, sem complicar a arquitetura antes de o sistema precisar.

## Como rodar com Docker

No meu notebook, desenvolvo a API usando Docker. Depois de clonar o projeto, crio o arquivo de ambiente a partir do exemplo e ajusto as variáveis do banco de acordo com os serviços definidos no Docker Compose:

```bash
cp .env.example .env
docker compose up -d --build
```

Com os containers de pé, gero a chave da aplicação e rodo as migrations dentro do container da API:

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

Se o serviço da aplicação tiver outro nome no seu `docker-compose.yml`, basta trocar `app` pelo nome usado no arquivo. A porta de acesso à API também segue a configuração do Compose.

## Como rodar sem Docker

Clone o projeto:

```bash
git clone https://github.com/deivson04/oficina-api.git
cd oficina-api
```

Instale as dependências:

```bash
composer install
```

Crie o arquivo de ambiente:

```bash
cp .env.example .env
php artisan key:generate
```

Configure o banco de dados no `.env` e rode as migrations:

```bash
php artisan migrate
```

Suba o servidor local:

```bash
php artisan serve
```

Por padrão, a API fica disponível em `http://localhost:8000/api`.

## Testes

Para rodar os testes do Laravel:

```bash
php artisan test
```

Com Docker:

```bash
docker compose exec app php artisan test
```

Ainda estou no começo dessa parte. Um dos próximos passos é cobrir melhor o fluxo de autenticação e recuperação de senha com testes automatizados.

## Próximos passos

- Fechar a recuperação de senha com envio por e-mail, expiração do token, revogação das sessões antigas e limite de tentativas
- Criar clientes e veículos, com busca rápida pela placa
- Criar ordens de serviço com defeito relatado, diagnóstico, peças, mão de obra e total
- Controlar o status do serviço, do orçamento até a entrega
- Registrar garantias e mostrar quantos dias ainda faltam para vencer
- Gerar o comprovante da garantia em PDF
- Alimentar o dashboard do front-end com dados reais

## Autor

Desenvolvido por **Deivson Araujo**.

Este é um projeto pessoal, feito para resolver um problema real e, ao mesmo tempo, fortalecer minha prática com Laravel, APIs REST e regras de negócio.
