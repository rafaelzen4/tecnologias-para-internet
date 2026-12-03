# Universidade Cronos

**My Crazy University — Projeto final PHP e MySQL**

Tema: universidade fictícia de ciência e tecnologia temporal. Slogan: Seu futuro começa em qualquer época.

Integrantes: **preencher com os nomes reais antes da entrega**.

O portal apresenta a instituição e permite administrar cursos e viajantes temporais, com busca, filtros, ordenação, paginação e validação. Tecnologias: PHP 8+, MySQL 8.0.16+ (recomendado 8.4 LTS), PDO/pdo_mysql, HTML5 e CSS3. As imagens SVG são originais do projeto. Não há dependências de Composer.

## Instalação (Windows)

1. Instale [XAMPP](https://www.apachefriends.org/pt_br/download.html), [MySQL Community Server](https://dev.mysql.com/downloads/mysql/) e [MySQL Workbench](https://dev.mysql.com/downloads/workbench/). Use o Apache do XAMPP e o serviço MySQL Community Server, sem iniciar o MariaDB do XAMPP na mesma porta.
2. Copie esta pasta `cronos` para `C:\xampp\htdocs\cronos`. Inicie Apache e o serviço do MySQL (Serviços do Windows). No Workbench, conecte a `127.0.0.1:3306` com o administrador criado na instalação.
3. Abra `sql/banco.sql` no Workbench e execute o script completo. Ele cria o banco, duas tabelas e registros de exemplo. Não apaga tabelas existentes.
4. Como administrador, execute os comandos abaixo, substituindo `SUA_SENHA_FORTE` por uma senha local própria. Se o usuário já existe, use as credenciais dele ou `ALTER USER` para redefini-las.

```sql
CREATE USER IF NOT EXISTS 'cronos_app'@'127.0.0.1' IDENTIFIED BY 'SUA_SENHA_FORTE';
GRANT SELECT, INSERT, UPDATE, DELETE ON cronos.* TO 'cronos_app'@'127.0.0.1';
```

5. Copie `config/conexao.local.exemplo.php` para `config/conexao.local.php`. Edite host, porta, banco, usuário e senha conforme a instalação. Esse arquivo não deve ir ao GitHub (`.gitignore`).
6. Confirme o driver com `C:\xampp\php\php.exe -m` (deve listar `PDO` e `pdo_mysql`). Caso necessário, habilite `extension=pdo_mysql` no `php.ini` do XAMPP e reinicie Apache.
7. Abra `http://localhost/cronos/`. Entre em Cursos e Viajantes para verificar a conexão. Se Apache usa outra porta, ajuste a URL. Se MySQL usa outra porta, ajuste a configuração.

Alternativa com PHP já instalado: na pasta do projeto execute `php -S localhost:8000` e abra `http://localhost:8000/` (MySQL continua necessário). Uso exclusivamente local para estudo; não exponha este painel sem autenticação na internet.

## Organização e documentação

- `index.php` e `institucional.php`: páginas públicas fictícias.
- `cursos/` e `viajantes/`: CRUDs, com formulários compartilhados entre cadastro e edição.
- `includes/`: funções, cabeçalho, rodapé, sessão, paginação.
- `config/`: conexão e exemplo de configuração.
- `sql/banco.sql`: esquema e exemplos.
- [Documentação sistêmica](docs/DOCUMENTACAO.md), [fluxograma](docs/fluxograma.svg), [modelo lógico](docs/modelo-logico.svg).
- [Evidências disponíveis](docs/evidencias/): validações, sintaxe e HTTP. Os seis testes práticos com MySQL estão pendentes de execução e captura local.

## Testes

Execute `php tests/validacoes.php` (ou `C:\xampp\php\php.exe tests/validacoes.php`). Depois siga os seis cenários em `docs/DOCUMENTACAO.md`, preenchendo os resultados reais e anexando prints. Os testes de validação não substituem os testes de integração.

## GitHub

Preencha os integrantes e resultados de teste. Crie um repositório vazio no GitHub; no terminal da pasta, execute:

```bash
git init
git add .
git commit -m "Projeto inicial Universidade Cronos"
git branch -M main
git remote add origin https://github.com/SEU_USUARIO/SEU_REPOSITORIO.git
git push -u origin main
```

Não envie senhas nem `conexao.local.php`. Confira se o repositório contém os arquivos SQL, PHP, CSS, SVG, documentação e evidências. O repositório deve ser criado e publicado pelo grupo.
