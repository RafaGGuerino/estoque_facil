# Estoque Fácil

Sistema web de controle de estoque com cadastro de categorias e produtos, autenticação de usuários e API REST.
Back-end em **PHP 8.3 no padrão MVC** (sem framework), banco **PostgreSQL no Supabase** e deploy em **container Docker na Vercel**.

| | |
| --- | --- |
| **Disciplina** | Desenvolvimento Web — UNAERP |
| **Aplicação (produção)** | https://estoquefacil-two.vercel.app |
| **Repositório** | https://github.com/RafaGGuerino/estoque_facil |

**Integrantes**

| Nome | RA |
| --- | --- |
| Henrique Falasco de Souza | 842798 |
| João Filipe Betin Pereira Leite | 842702 |
| Miguel Mendes Sant'Ana | 842754 |
| Rafael Gonçalves Guerino | 843194 |

## Sumário

1. [Visão geral e escopo](#1-visão-geral-e-escopo)
2. [Arquitetura do sistema](#2-arquitetura-do-sistema)
3. [Modelagem do banco de dados](#3-modelagem-do-banco-de-dados)
4. [Rotas e endpoints](#4-rotas-e-endpoints)
5. [Guia de implantação (deploy)](#5-guia-de-implantação-deploy)
6. [Segurança](#6-segurança)
7. [Testes](#7-testes)
8. [Evidências de funcionamento](#8-evidências-de-funcionamento)

---

## 1. Visão geral e escopo

### Problema

Pequenos comércios e empreendedores costumam controlar o estoque em planilhas ou cadernos: é difícil saber
quantas unidades restam, quais produtos acabaram e quanto dinheiro está parado no estoque. O **Estoque Fácil**
centraliza esse controle em uma aplicação web simples, acessível de qualquer navegador.

Este projeto continua o trabalho do bimestre anterior (Java + Spring Boot + H2 local), agora reescrito em PHP MVC,
com contas de usuário, banco relacional em nuvem e publicação com HTTPS.

### Público-alvo

Pequenos lojistas, papelarias, mercearias, microempreendedores e estoques domésticos que precisam de um
controle simples, sem instalar nada.

### Requisitos funcionais (RF)

| ID | Requisito |
| --- | --- |
| RF01 | O visitante pode criar uma conta informando nome, e-mail e senha (com confirmação). |
| RF02 | O usuário pode entrar com e-mail e senha e sair do sistema (logout). |
| RF03 | O usuário pode cadastrar, listar, buscar por nome, editar e excluir **categorias**. |
| RF04 | O sistema impede excluir uma categoria que ainda tenha produtos. |
| RF05 | O usuário pode cadastrar, listar, editar e excluir **produtos**, informando nome, categoria, preço e quantidade. |
| RF06 | A lista de produtos pode ser filtrada por nome e por categoria. |
| RF07 | O painel inicial mostra total de produtos, categorias, unidades em estoque, valor total e alerta de produtos zerados. |
| RF08 | Cada usuário vê e altera apenas as próprias categorias e produtos. |
| RF09 | As mesmas operações de categorias e produtos estão disponíveis em uma API REST em JSON. |

### Requisitos não funcionais (RNF)

| ID | Requisito |
| --- | --- |
| RNF01 | Back-end em PHP 8.3 com padrão MVC e separação entre rotas, regras de negócio e acesso a dados. |
| RNF02 | Banco relacional PostgreSQL hospedado em nuvem (Supabase), com tabelas e colunas em snake_case. |
| RNF03 | Aplicação publicada com HTTPS (Vercel) e conectada ao banco remoto por conexão criptografada (TLS). |
| RNF04 | Senhas armazenadas apenas como hash bcrypt (`password_hash`). |
| RNF05 | Todas as consultas usam prepared statements (proteção contra SQL Injection). |
| RNF06 | Toda saída HTML é escapada e há Content-Security-Policy (proteção contra XSS). |
| RNF07 | Formulários protegidos por token CSRF; cookie de sessão HttpOnly, Secure e SameSite. |
| RNF08 | Validação dos dados no navegador (HTML5/JS) e novamente no servidor. |
| RNF09 | Credenciais somente em variáveis de ambiente; o repositório traz apenas `.env.example`. |
| RNF10 | Interface responsiva, utilizável em celular e desktop. |

---

## 2. Arquitetura do sistema

![Diagrama de arquitetura](docs/diagramas/arquitetura.svg)

O navegador (ou um cliente HTTP, no caso da API) envia a requisição por HTTPS à Vercel, que executa um
container Docker com Apache + PHP. Toda requisição entra por `public/index.php` (**front controller**), passa
pelo **roteador** e pelos **middlewares** (login, CSRF, JSON) e chega ao **controller**. O controller chama o
**service**, que aplica as regras de negócio e usa os **models** para ler e gravar no PostgreSQL do Supabase.
Por fim, o controller devolve uma **view** (HTML) ou JSON.

Na Vercel o container roda como função: podem existir várias instâncias ao mesmo tempo e elas são desligadas
quando ficam ociosas. Por isso a **sessão de login não fica em arquivo**, como no padrão do PHP: a classe
`Core\SessaoBanco` grava as sessões na tabela `sessoes` do PostgreSQL, e qualquer instância reconhece o usuário logado.

### Camadas do MVC

| Camada | Pasta | Responsabilidade |
| --- | --- | --- |
| Front controller | `public/index.php` | Ponto único de entrada; inicia sessão, cabeçalhos de segurança e trata erros. |
| Rotas | `config/routes.php`, `app/Core/Router.php` | Associa método HTTP + caminho ao controller e aos middlewares. |
| Middlewares | `app/Middlewares` | Exigem login, bloqueiam formulários sem token CSRF e exigem JSON na API. |
| Controllers (C) | `app/Controllers` | Recebem a requisição, chamam o service e escolhem a resposta (view, redirect ou JSON). |
| Services | `app/Services` | Regras de negócio: cadastro e login, nome de categoria único, categoria do próprio usuário etc. |
| Validations | `app/Validations` | Regras de validação de cada entidade (as mesmas aplicadas no HTML). |
| Models (M) | `app/Models` | Acesso ao banco com PDO e prepared statements; sempre filtram por `usuario_id`. |
| Views (V) | `app/Views` | Templates PHP; todo dado impresso passa por `e()` (`htmlspecialchars`). |

### Estrutura de diretórios

```text
estoque_facil/
├── app/
│   ├── bootstrap.php          # autoloader, .env e configuração inicial
│   ├── helpers.php            # funções das views: e(), csrf_campo(), moeda()...
│   ├── Core/                  # "mini framework" do projeto
│   │   ├── Router.php         # roteamento e despacho para os controllers
│   │   ├── Request.php        # método, caminho e dados da requisição
│   │   ├── Controller.php     # base: view(), json(), redirecionar()
│   │   ├── View.php           # renderização de templates com layout
│   │   ├── Database.php       # conexão PDO única (DATABASE_URL)
│   │   ├── Session.php        # sessão segura e mensagens flash
│   │   ├── SessaoBanco.php    # grava as sessões na tabela sessoes
│   │   ├── Csrf.php           # geração e verificação do token CSRF
│   │   ├── Env.php            # leitura de variáveis de ambiente
│   │   ├── Erros.php          # resposta de erro em HTML ou JSON
│   │   ├── HttpException.php  # exceção com status HTTP
│   │   └── CabecalhosSeguranca.php
│   ├── Controllers/
│   │   ├── AuthController.php, PainelController.php
│   │   ├── CategoriaController.php, ProdutoController.php
│   │   ├── SistemaController.php      # /health
│   │   └── Api/                       # controllers da API REST
│   ├── Middlewares/           # Autenticado, Visitante, VerificarCsrf, ExigirJson
│   ├── Models/                # Usuario, Categoria, Produto
│   ├── Services/              # AuthService, CategoriaService, ProdutoService
│   ├── Validations/           # regras de validação + ValidacaoException
│   └── Views/                 # layouts, auth, painel, categorias, produtos, erros
├── config/routes.php          # tabela de rotas
├── public/                    # única pasta exposta na web
│   ├── index.php              # front controller
│   ├── .htaccess              # envia as rotas para o index.php
│   ├── css/style.css
│   └── js/app.js              # confirmação de exclusão e de senha
├── docs/
│   ├── schema.sql             # script do banco
│   ├── diagramas/             # arquitetura.svg e der.svg
│   └── documentacao.pdf       # esta documentação em PDF
├── docker/                    # configuração do Apache e do PHP
├── tests/smoke.sh             # teste de fumaça (local ou produção)
├── Dockerfile                 # imagem usada na Vercel e localmente
├── docker-compose.yml         # ambiente local: app + PostgreSQL
└── .env.example               # modelo das variáveis de ambiente
```

### Fluxo de uma requisição (exemplo: salvar um produto)

1. O formulário envia `POST /produtos` com os campos e o token `_csrf`.
2. `public/index.php` cria o `Request`, inicia a sessão e chama `Router::despachar()`.
3. O roteador encontra a rota e executa os middlewares `Autenticado` e `VerificarCsrf`.
4. `ProdutoController::salvar()` lê os campos e chama `ProdutoService::criar()`.
5. O service normaliza o preço (`24,90` → `24.90`), valida com `ProdutoValidacao` e confirma que a categoria pertence ao usuário.
6. `Produto::criar()` executa um `INSERT` com prepared statement no PostgreSQL.
7. O controller grava a mensagem de sucesso na sessão e redireciona para `/produtos` (padrão Post/Redirect/Get).
8. Se houver erro de validação, o formulário é exibido de novo com status 422 e as mensagens em cada campo.

---

## 3. Modelagem do banco de dados

Script completo: [`docs/schema.sql`](docs/schema.sql).

![Diagrama entidade-relacionamento](docs/diagramas/der.svg)

**Relacionamentos**

- `usuarios` 1:N `categorias` — cada categoria pertence a um usuário.
- `categorias` 1:N `produtos` — cada produto pertence a uma categoria (exclusão da categoria bloqueada se houver produtos).
- `usuarios` 1:N `produtos` — cada produto pertence a um usuário (usado para isolar os dados de cada conta).
- `sessoes` é uma tabela técnica, sem relacionamento: guarda as sessões de login do PHP (ver seção 2).

### Dicionário de dados

#### Tabela `usuarios`

| Coluna | Tipo | Restrições | Descrição |
| --- | --- | --- | --- |
| id | BIGINT | PK, identity | Identificador do usuário. |
| nome | VARCHAR(100) | NOT NULL | Nome exibido no sistema. |
| email | VARCHAR(150) | NOT NULL, UNIQUE | E-mail de login, salvo em minúsculas. |
| senha_hash | VARCHAR(255) | NOT NULL | Hash bcrypt da senha (`password_hash`). |
| criado_em | TIMESTAMPTZ | NOT NULL, default `now()` | Data de criação. |
| atualizado_em | TIMESTAMPTZ | NOT NULL, default `now()` | Data da última alteração. |

#### Tabela `categorias`

| Coluna | Tipo | Restrições | Descrição |
| --- | --- | --- | --- |
| id | BIGINT | PK, identity | Identificador da categoria. |
| usuario_id | BIGINT | NOT NULL, FK → `usuarios.id` (ON DELETE CASCADE) | Dono da categoria. |
| nome | VARCHAR(60) | NOT NULL, UNIQUE (`usuario_id`, `lower(nome)`) | Nome, único por usuário sem diferenciar maiúsculas. |
| descricao | VARCHAR(255) | NULL | Descrição opcional. |
| criado_em | TIMESTAMPTZ | NOT NULL, default `now()` | Data de criação. |
| atualizado_em | TIMESTAMPTZ | NOT NULL, default `now()` | Data da última alteração. |

#### Tabela `produtos`

| Coluna | Tipo | Restrições | Descrição |
| --- | --- | --- | --- |
| id | BIGINT | PK, identity | Identificador (exibido como "Código #"). |
| usuario_id | BIGINT | NOT NULL, FK → `usuarios.id` (ON DELETE CASCADE) | Dono do produto. |
| categoria_id | BIGINT | NOT NULL, FK → `categorias.id` | Categoria do produto (impede excluir categoria em uso). |
| nome | VARCHAR(100) | NOT NULL | Nome do produto. |
| preco | NUMERIC(10,2) | NOT NULL, CHECK (`preco > 0`) | Preço unitário em reais. |
| quantidade | INTEGER | NOT NULL, default 0, CHECK (0 a 999999) | Unidades em estoque. |
| criado_em | TIMESTAMPTZ | NOT NULL, default `now()` | Data de criação. |
| atualizado_em | TIMESTAMPTZ | NOT NULL, default `now()` | Data da última alteração. |

#### Tabela `sessoes`

| Coluna | Tipo | Restrições | Descrição |
| --- | --- | --- | --- |
| id | VARCHAR(128) | PK | ID da sessão (valor do cookie `estoque_sessao`). |
| dados | TEXT | NOT NULL | Conteúdo de `$_SESSION` serializado em base64. |
| expira_em | TIMESTAMPTZ | NOT NULL | Validade; renovada a cada acesso. Sessões vencidas são apagadas. |
| atualizado_em | TIMESTAMPTZ | NOT NULL, default `now()` | Último acesso. |

**Índices**: `ix_produtos_usuario_id` e `ix_produtos_categoria_id` (chaves estrangeiras),
`uq_categorias_usuario_id_nome` (unicidade do nome da categoria) e `ix_sessoes_expira_em` (limpeza de sessões vencidas).

**Row Level Security**: o script ativa RLS em todas as tabelas. Assim a API pública que o Supabase cria
automaticamente não expõe nenhum dado; a aplicação PHP conecta como dona das tabelas e mantém o acesso.

---

## 4. Rotas e endpoints

Os parâmetros `{id}` aceitam apenas números. Rotas inexistentes retornam **404**; método não permitido, **405**.

### 4.1 Telas (HTML)

Formulários HTML só enviam GET e POST; para `PUT` e `DELETE` o formulário envia o campo oculto `_method`.
Todo `POST`/`PUT`/`DELETE` exige o campo `_csrf` (sem ele: **403**).

| Método | Rota | Parâmetros | Autenticação | Resposta |
| --- | --- | --- | --- | --- |
| GET | `/` | — | Sim | 200 painel com indicadores; 302 → `/login` sem sessão |
| GET | `/login` | — | Não (visitante) | 200 formulário; 302 → `/` se já logado |
| POST | `/login` | `email`, `senha` | Não | 302 → `/`; 401 com mensagem se e-mail/senha inválidos |
| GET | `/cadastro` | — | Não (visitante) | 200 formulário |
| POST | `/cadastro` | `nome`, `email`, `senha`, `senha_confirmacao` | Não | 302 → `/` (já logado); 422 com erros por campo |
| POST | `/logout` | — | Sim | 302 → `/login` |
| GET | `/categorias` | query `busca` (opcional) | Sim | 200 lista com quantidade de produtos |
| GET | `/categorias/novo` | — | Sim | 200 formulário |
| POST | `/categorias` | `nome`, `descricao` (opcional) | Sim | 302 → `/categorias`; 422 com erros |
| GET | `/categorias/{id}/editar` | `id` | Sim | 200 formulário preenchido; 404 |
| PUT | `/categorias/{id}` | `_method=PUT`, `nome`, `descricao` | Sim | 302 → `/categorias`; 422; 404 |
| DELETE | `/categorias/{id}` | `_method=DELETE` | Sim | 302 → `/categorias` (com aviso se houver produtos); 404 |
| GET | `/produtos` | query `busca`, `categoria` (opcionais) | Sim | 200 lista filtrada |
| GET | `/produtos/novo` | query `categoria` (opcional) | Sim | 200 formulário; 302 → `/categorias/novo` se não houver categorias |
| POST | `/produtos` | `nome`, `categoria_id`, `preco`, `quantidade` | Sim | 302 → `/produtos`; 422 com erros |
| GET | `/produtos/{id}/editar` | `id` | Sim | 200 formulário preenchido; 404 |
| PUT | `/produtos/{id}` | `_method=PUT`, `nome`, `categoria_id`, `preco`, `quantidade` | Sim | 302 → `/produtos`; 422; 404 |
| DELETE | `/produtos/{id}` | `_method=DELETE` | Sim | 302 → `/produtos`; 404 |

### 4.2 API REST (JSON)

A API usa o mesmo cookie de sessão das telas: faça `POST /api/login` e reenvie o cookie `estoque_sessao`.
`POST` e `PUT` exigem `Content-Type: application/json` (senão **415**). Sem login: **401** `{"erro": "..."}`.

| Método | Rota | Parâmetros / corpo | Autenticação | Resposta |
| --- | --- | --- | --- | --- |
| POST | `/api/login` | `{"email", "senha"}` | Não | 200 `{"usuario": {...}}` + cookie; 401 |
| POST | `/api/logout` | — | Sim | 204 sem corpo |
| GET | `/api/categorias` | query `busca` | Sim | 200 lista de categorias |
| GET | `/api/categorias/{id}` | `id` | Sim | 200 categoria; 404 |
| POST | `/api/categorias` | `{"nome", "descricao"?}` | Sim | 201 categoria + cabeçalho `Location`; 422 `{"erro", "erros"}` |
| PUT | `/api/categorias/{id}` | `{"nome", "descricao"?}` | Sim | 200 categoria; 404; 422 |
| DELETE | `/api/categorias/{id}` | `id` | Sim | 204; 404; 409 se houver produtos |
| GET | `/api/produtos` | query `busca`, `categoria_id` | Sim | 200 lista de produtos |
| GET | `/api/produtos/{id}` | `id` | Sim | 200 produto; 404 |
| POST | `/api/produtos` | `{"nome", "categoria_id", "preco", "quantidade"}` | Sim | 201 produto + `Location`; 422 |
| PUT | `/api/produtos/{id}` | `{"nome", "categoria_id", "preco", "quantidade"}` (todos) | Sim | 200 produto; 404; 422 |
| DELETE | `/api/produtos/{id}` | `id` | Sim | 204; 404 |

### 4.3 Sistema

| Método | Rota | Autenticação | Resposta |
| --- | --- | --- | --- |
| GET | `/health` | Não | 200 `{"status":"ok","banco":"ok"}`; 503 se o banco não responder |

### Exemplos

```bash
# Login (guarda o cookie de sessão em cookies.txt)
curl -c cookies.txt -H "Content-Type: application/json" \
     -d '{"email":"maria@exemplo.com","senha":"minhasenha123"}' \
     https://estoquefacil-two.vercel.app/api/login

# Criar produto
curl -b cookies.txt -H "Content-Type: application/json" \
     -d '{"nome":"Caderno","categoria_id":1,"preco":24.90,"quantidade":30}' \
     https://estoquefacil-two.vercel.app/api/produtos
```

Resposta `201 Created`:

```json
{
  "id": 7,
  "nome": "Caderno",
  "preco": 24.9,
  "quantidade": 30,
  "categoria_id": 1,
  "categoria_nome": "Papelaria",
  "criado_em": "2026-12-06 20:01:27.71829-03",
  "atualizado_em": "2026-12-06 20:01:27.71829-03"
}
```

Resposta `422` (dados inválidos):

```json
{
  "erro": "Dados inválidos.",
  "erros": { "preco": "O preço deve ser maior que zero." }
}
```

---

## 5. Guia de implantação (deploy)

### 5.1 Variáveis de ambiente

| Variável | Exemplo | Descrição |
| --- | --- | --- |
| `APP_ENV` | `production` | Ambiente da aplicação. |
| `APP_DEBUG` | `false` | `true` mostra o detalhe dos erros na tela (somente local). |
| `DATABASE_URL` | `postgresql://postgres.abc:SENHA@aws-0-us-east-1.pooler.supabase.com:5432/postgres` | Conexão com o banco; `sslmode=require` é o padrão. |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_SSLMODE` | — | Alternativa à `DATABASE_URL` (usada no ambiente local). |

As credenciais reais ficam apenas nas configurações do projeto na Vercel ou no arquivo `.env` local, que está no `.gitignore`.
O repositório traz somente o modelo [`.env.example`](.env.example).

### 5.2 Banco de dados no Supabase

1. Crie uma conta em https://supabase.com e um projeto (**New project**). Escolha a região **East US (North Virginia)**, perto da região padrão das funções da Vercel (Washington, D.C.), e anote a senha do banco.
2. No projeto, abra **SQL Editor → New query**, cole o conteúdo de `docs/schema.sql` e clique em **Run**. As tabelas `usuarios`, `categorias`, `produtos` e `sessoes` aparecem em **Table Editor**.
3. Clique em **Connect** (topo da página) e copie a connection string do **Session pooler** (porta 5432). Use o *Session pooler* porque a Vercel não acessa o endereço direto do Supabase (somente IPv6).
4. Troque `[YOUR-PASSWORD]` pela senha do banco. Se a senha tiver caracteres especiais (`@`, `#`, `/`...), codifique-os (ex.: `@` → `%40`).

### 5.3 Aplicação na Vercel

1. Garanta que o código está na branch `main` do GitHub.
2. Crie uma conta em https://vercel.com entrando com o GitHub.
3. Clique em **Add New → Project** e importe o repositório `estoque_facil`. Se o repositório for de outra conta do GitHub, a Vercel oferece clonar uma cópia para a sua conta e fazer o deploy a partir dela.
4. Dê ao projeto um nome **só com letras minúsculas, números e hífen** (ex.: `estoquefacil`). Com `_` no nome, o build termina mas o envio da imagem falha com `NAME_INVALID`, porque o registro de containers da Vercel não aceita esse caractere.
5. A Vercel detecta o `Dockerfile` na raiz e escolhe o preset **Container**. Se aparecer outro preset, selecione **Container** em *Framework Preset*.
6. Em **Environment Variables**, cadastre `DATABASE_URL` (connection string do passo 5.2) como **Secret**, e `APP_ENV=production` e `APP_DEBUG=false` como **Config**. Se o deploy já tiver sido feito sem elas, cadastre e use **Deployments → ⋯ → Redeploy**.
7. Clique em **Deploy** e aguarde o build da imagem.
8. A aplicação fica no domínio exibido no painel; a deste projeto é `https://estoquefacil-two.vercel.app`. Cada `push` na `main` gera um novo deploy de produção; outras branches geram deploys de pré-visualização.

> O Apache escuta a porta da variável `PORT` (padrão 80, o mesmo que a Vercel usa). Se mudar a porta, defina `PORT` nas variáveis do projeto.

> Plano gratuito: a Vercel desliga as instâncias ociosas (o primeiro acesso depois de um tempo parado é mais lento) e o Supabase pausa projetos sem uso por 7 dias. Acesse a aplicação antes da apresentação.

### 5.4 Verificação

```bash
curl https://estoquefacil-two.vercel.app/health      # {"status":"ok","banco":"ok"}
bash tests/smoke.sh https://estoquefacil-two.vercel.app
```

### 5.5 Execução local

**Com Docker** (PHP + PostgreSQL, o schema é aplicado automaticamente):

```bash
cp .env.example .env
docker compose up --build
# http://localhost:8080
```

**Sem Docker** (PHP 8.1+ com a extensão `pdo_pgsql` e um PostgreSQL local ou o próprio Supabase):

```bash
cp .env.example .env          # ajuste DB_HOST=localhost ou preencha DATABASE_URL
psql "postgresql://usuario:senha@localhost:5432/estoque_facil" -f docs/schema.sql
php -S localhost:8080 -t public
```

---

## 6. Segurança

| Ameaça | Proteção | Onde |
| --- | --- | --- |
| Vazamento de senhas | Hash bcrypt com `password_hash` / `password_verify` | `AuthService` |
| SQL Injection | Prepared statements (PDO, `ATTR_EMULATE_PREPARES = false`) em todas as consultas | `app/Models` |
| XSS | `htmlspecialchars` em toda saída (`e()`) + Content-Security-Policy | `helpers.php`, `CabecalhosSeguranca` |
| CSRF | Token por sessão em todo formulário; API só aceita JSON; cookie SameSite=Lax | `Csrf`, `VerificarCsrf`, `ExigirJson` |
| Sequestro e fixação de sessão | Cookie HttpOnly + Secure, modo estrito (ID desconhecido é descartado), novo ID no login, logout por POST | `Session`, `SessaoBanco`, `AuthService` |
| Acesso a dados de outro usuário | Toda consulta filtra por `usuario_id`; recurso de outro usuário retorna 404 | `Models`, `Services` |
| Rotas sem login | Middleware `Autenticado` (302 nas telas, 401 na API) | `config/routes.php` |
| Exposição de detalhes de erro | Mensagem genérica em produção; detalhe só no log | `public/index.php` |
| Credenciais no GitHub | Variáveis de ambiente; `.env` no `.gitignore` | `.env.example` |
| Acesso pela API pública do Supabase | Row Level Security ativo nas tabelas | `docs/schema.sql` |

---

## 7. Testes

O script [`tests/smoke.sh`](tests/smoke.sh) percorre os fluxos principais e confere 38 respostas HTTP:
cadastro, login e logout, CSRF, CRUD de categorias e produtos pelas telas, validações e
todos os endpoints da API. Funciona contra o ambiente local ou de produção:

```bash
bash tests/smoke.sh http://localhost:8080
bash tests/smoke.sh https://estoquefacil-two.vercel.app
```

---

## 8. Evidências de funcionamento

As capturas abaixo foram feitas no domínio de produção (`https://estoquefacil-two.vercel.app`) em 06/12/2026, com uma conta de demonstração. Os arquivos estão em [`docs/evidencias`](docs/evidencias).

### 8.1 Login

Tela de login em `https://estoquefacil-two.vercel.app/login`.

![8.1 Login](docs/evidencias/01-login.png)

### 8.2 Cadastro de conta

Formulário de criação de conta preenchido; a senha é validada no navegador (mínimo de 8 caracteres e confirmação igual) e no servidor, e é gravada com bcrypt.

![8.2 Cadastro de conta](docs/evidencias/02-cadastro-conta.png)

### 8.3 Painel

Depois do login: resumo do estoque do usuário (produtos, categorias, unidades, valor total e aviso de produtos sem estoque).

![8.3 Painel](docs/evidencias/03-painel.png)

### 8.4 Listagem de categorias

Categorias do usuário com a quantidade de produtos de cada uma.

![8.4 Listagem de categorias](docs/evidencias/04-categorias.png)

### 8.5 Cadastro de produto

Formulário de novo produto, com a categoria escolhida entre as do usuário.

![8.5 Cadastro de produto](docs/evidencias/05-produto-cadastro.png)

### 8.6 Listagem de produtos

Após salvar: mensagem de sucesso e listagem com busca por nome e filtro por categoria.

![8.6 Listagem de produtos](docs/evidencias/06-produtos-listagem.png)

### 8.7 Edição de produto

Edição do produto 9 (preço de R$ 10,49 para R$ 10,99 e estoque de 30 para 28).

![8.7 Edição de produto](docs/evidencias/07-produto-edicao.png)

### 8.8 Exclusão de produto — antes

Produto localizado pela busca; o botão **Excluir** pede confirmação antes de enviar o `DELETE`.

![8.8 Exclusão de produto — antes](docs/evidencias/08-produto-exclusao.png)

### 8.9 Exclusão de produto — depois

Produto excluído: mensagem de sucesso e listagem sem o item.

![8.9 Exclusão de produto — depois](docs/evidencias/09-produto-excluido.png)

### 8.10 API REST

`GET /api/produtos` com a sessão do usuário logado, retornando os produtos em JSON.

![8.10 API REST](docs/evidencias/10-api.png)
