-- =====================================================================
-- Estoque Fácil — schema do banco de dados (PostgreSQL 15+ / Supabase)
--
-- Padrão de nomes: tabelas e colunas em snake_case, chave primária "id"
-- e chaves estrangeiras "<entidade>_id".
--
-- Como usar:
--   Supabase: SQL Editor > New query > colar este arquivo > Run
--   psql:     psql "$DATABASE_URL" -f docs/schema.sql
-- O script pode ser executado mais de uma vez (IF NOT EXISTS).
-- =====================================================================

BEGIN;

-- ---------------------------------------------------------------------
-- usuarios: contas de acesso ao sistema
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id            BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nome          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    senha_hash    VARCHAR(255) NOT NULL,  -- hash bcrypt gerado por password_hash()
    criado_em     TIMESTAMPTZ  NOT NULL DEFAULT now(),
    atualizado_em TIMESTAMPTZ  NOT NULL DEFAULT now(),
    CONSTRAINT uq_usuarios_email UNIQUE (email)
);

-- ---------------------------------------------------------------------
-- categorias: agrupam os produtos de cada usuário (usuarios 1:N categorias)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias (
    id            BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    usuario_id    BIGINT       NOT NULL,
    nome          VARCHAR(60)  NOT NULL,
    descricao     VARCHAR(255),
    criado_em     TIMESTAMPTZ  NOT NULL DEFAULT now(),
    atualizado_em TIMESTAMPTZ  NOT NULL DEFAULT now(),
    CONSTRAINT fk_categorias_usuario_id
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
);

-- O mesmo usuário não pode repetir o nome de uma categoria (sem diferenciar maiúsculas).
CREATE UNIQUE INDEX IF NOT EXISTS uq_categorias_usuario_id_nome
    ON categorias (usuario_id, lower(nome));

-- ---------------------------------------------------------------------
-- produtos: itens do estoque (categorias 1:N produtos, usuarios 1:N produtos)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS produtos (
    id            BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    usuario_id    BIGINT        NOT NULL,
    categoria_id  BIGINT        NOT NULL,
    nome          VARCHAR(100)  NOT NULL,
    preco         NUMERIC(10,2) NOT NULL,
    quantidade    INTEGER       NOT NULL DEFAULT 0,
    criado_em     TIMESTAMPTZ   NOT NULL DEFAULT now(),
    atualizado_em TIMESTAMPTZ   NOT NULL DEFAULT now(),
    CONSTRAINT fk_produtos_usuario_id
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE,
    -- Sem CASCADE: uma categoria com produtos não pode ser excluída.
    CONSTRAINT fk_produtos_categoria_id
        FOREIGN KEY (categoria_id) REFERENCES categorias (id),
    CONSTRAINT ck_produtos_preco CHECK (preco > 0),
    CONSTRAINT ck_produtos_quantidade CHECK (quantidade BETWEEN 0 AND 999999)
);

CREATE INDEX IF NOT EXISTS ix_produtos_usuario_id   ON produtos (usuario_id);
CREATE INDEX IF NOT EXISTS ix_produtos_categoria_id ON produtos (categoria_id);

-- ---------------------------------------------------------------------
-- sessoes: sessões de login do PHP. Ficam no banco porque, na Vercel,
-- cada requisição pode ser atendida por uma instância diferente do
-- container, e arquivos locais não são compartilhados entre elas.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sessoes (
    id            VARCHAR(128) PRIMARY KEY,   -- ID da sessão (valor do cookie)
    dados         TEXT         NOT NULL,      -- conteúdo de $_SESSION em base64
    expira_em     TIMESTAMPTZ  NOT NULL,
    atualizado_em TIMESTAMPTZ  NOT NULL DEFAULT now()
);

CREATE INDEX IF NOT EXISTS ix_sessoes_expira_em ON sessoes (expira_em);

-- ---------------------------------------------------------------------
-- Row Level Security
-- O Supabase publica as tabelas do schema "public" na sua API REST.
-- Ativar RLS sem criar políticas bloqueia esse acesso externo; a aplicação
-- PHP conecta como dona das tabelas e por isso continua com acesso normal.
-- ---------------------------------------------------------------------
ALTER TABLE usuarios   ENABLE ROW LEVEL SECURITY;
ALTER TABLE categorias ENABLE ROW LEVEL SECURITY;
ALTER TABLE produtos   ENABLE ROW LEVEL SECURITY;
ALTER TABLE sessoes    ENABLE ROW LEVEL SECURITY;

COMMIT;
