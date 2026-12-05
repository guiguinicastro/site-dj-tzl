-- 1) No pgAdmin4: botão direito em Databases > Create > Database... > nome: djtzl
-- 2) Clique no banco "djtzl" > Tools > Query Tool, cole o script abaixo e execute (F5)

CREATE TABLE IF NOT EXISTS contatos (
    id           SERIAL PRIMARY KEY,
    nome         VARCHAR(120) NOT NULL,
    email        VARCHAR(160) NOT NULL,
    telefone     VARCHAR(30),
    tipo_evento  VARCHAR(60),
    data_evento  DATE,
    local_evento VARCHAR(160),
    mensagem     TEXT,
    criado_em    TIMESTAMP NOT NULL DEFAULT NOW()
);

-- Para ver os dados: SELECT * FROM contatos ORDER BY criado_em DESC;