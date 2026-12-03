# Documentação sistêmica — Universidade Cronos

Projeto My Crazy University | Integrantes: preencher | Tema: ciência e tecnologia temporal.

## 1. Documentação da aplicação

A Cronos é uma universidade fictícia fundada em 2145, com cursos de viagem temporal. O sistema resolve a necessidade de centralizar o catálogo acadêmico e os vínculos dos viajantes, reduzindo cadastros duplicados e registros sem curso. O visitante pode conhecer a instituição; o operador local administra os dois cadastros. Não há autenticação nesta versão acadêmica.

| Arquivo | Responsabilidade |
|---|---|
| `index.php` | Slogan, cursos inaugurais (conteúdo institucional estático), diferenciais e navegação. |
| `institucional.php` | História, missão, visão, valores e estrutura. |
| `config/conexao.php` | Criação e reutilização da conexão PDO, tratamento de falha. |
| `config/conexao.local.exemplo.php` | Modelo de credenciais; configuração real em arquivo local ignorado pelo Git. |
| `includes/bootstrap.php` | Inicia sessão e importa funções e conexão. |
| `includes/funcoes.php` | Validações, escape de HTML, token CSRF, mensagens e helper de consultas. |
| `includes/header.php`, `footer.php` | Estrutura HTML e navegação reutilizáveis. |
| `includes/listagem.php` | Contagem, LIMIT, OFFSET e links de páginas. |
| `cursos/index.php`, `viajantes/index.php` | Consultas, busca, filtros e ordenação. |
| `cursos/formulario.php`, `viajantes/formulario.php` | Cadastro (INSERT) e edição (SELECT por ID e UPDATE). |
| `cursos/excluir.php`, `viajantes/excluir.php` | Identificação por ID, confirmação e DELETE via POST. |
| `assets/` | CSS responsivo e ilustrações SVG originais. |
| `sql/banco.sql` | DDL, restrições e exemplos iniciais. |
| `tests/validacoes.php` | Testes locais de funções sem conexão ao MySQL. |

### Funcionamento e fluxo

- **Create:** formulário HTML com `method="post"`; PHP lê `$_POST`, valida e executa INSERT se não houver erros.
- **Read:** listagem por GET e SELECT; `fetchAll()` retorna registros associativos. Viajantes usa JOIN para exibir o nome do curso. Formulário de edição e confirmação usam `fetch()` para obter um registro.
- **Update:** ID da URL validado; SELECT carrega campos; POST valida novos dados e executa UPDATE com WHERE id. O ID não é alterado.
- **Delete:** GET mostra confirmação; POST com token CSRF válido executa DELETE com WHERE id. A FK impede apagar curso referenciado.

As validações HTML ajudam o usuário, mas o PHP revalida campos obrigatórios, limites, opções permitidas, e-mail, inteiros e existência de curso. O PDO usa DSN MySQL com utf8mb4, modo de exceções, fetch associativo e prepares nativos. A função `buscar()` realiza `prepare()`, `bindValue()` (com `PDO::PARAM_INT` para inteiros) e `execute()`. As mensagens não expõem exceções internas. Após gravação ou exclusão aceita, ocorre redirecionamento GET (padrão POST/Redirect/GET).

![Fluxograma de dados](fluxograma.svg)

A pesquisa usa `LIKE :q` com `%termo%`; em viajantes, nome e e-mail têm parâmetros separados. Filtros: categoria dos cursos ou status do viajante. A ordenação aceita somente chaves conhecidas de um mapa interno, pois nomes de colunas e direção não podem ser ligados como valores. A consulta COUNT(*) aplica os mesmos filtros; a página é limitada a cinco registros e usa `OFFSET = (pagina - 1) * 5`. A URL da paginação mantém a busca, filtro e ordenação. A chave ID desempata nomes iguais.

Segurança: prepared statements contra injeção por valores, allowlist da ordenação, `htmlspecialchars()` nas saídas dinâmicas, token CSRF e POST nas alterações, limites de campos, credenciais ignoradas pelo Git e conta de banco com permissões limitadas. Não há controle de acesso; o painel é apenas para uso local.

## 2. Modelagem do banco

![Modelo lógico](modelo-logico.svg)

`cursos (id PK, nome UQ, categoria, carga_horaria)`

`viajantes (id PK, nome, email UQ, ano_origem, status, curso_id FK → cursos.id)`

Cardinalidade: um curso pode ter zero ou muitos viajantes (0..N); cada viajante pertence obrigatoriamente a exatamente um curso (1..1). InnoDB aplica `ON DELETE RESTRICT ON UPDATE RESTRICT`.

| Tabela | Campo | Tipo | Restrições / descrição |
|---|---|---|---|
| cursos | id | INT UNSIGNED | PK, AUTO_INCREMENT; identificador |
| cursos | nome | VARCHAR(120) | NOT NULL, UNIQUE; nome acadêmico |
| cursos | categoria | ENUM | NOT NULL; Engenharia, Ciências, História, Segurança, Exploração |
| cursos | carga_horaria | SMALLINT UNSIGNED | NOT NULL, CHECK 40–5000; horas de formação |
| viajantes | id | INT UNSIGNED | PK, AUTO_INCREMENT; matrícula interna |
| viajantes | nome | VARCHAR(120) | NOT NULL; nome do aluno |
| viajantes | email | VARCHAR(150) | NOT NULL, UNIQUE; contato |
| viajantes | ano_origem | SMALLINT UNSIGNED | NOT NULL, CHECK 1–9999; ano de origem |
| viajantes | status | ENUM | NOT NULL; Ativo, Em missão ou Inativo; padrão Ativo |
| viajantes | curso_id | INT UNSIGNED | NOT NULL, FK para cursos.id; curso do aluno |

1. As entidades foram separadas para evitar repetir nome, categoria e carga horária do curso em cada viajante. A FK representa o vínculo.
2. PK impede IDs duplicados, UNIQUE impede duplicar e-mail/nome de curso, FK impede referências órfãs, CHECK impõe limites e NOT NULL impede nulos. PHP rejeita campos vazios e e-mail inválido, regras não completamente cobertas pelo SQL. O MySQL deve operar em modo estrito para rejeitar valores ENUM inválidos.
3. Excluir um viajante não exclui o curso. Excluir curso com viajantes é bloqueado por RESTRICT. É preciso transferir ou excluir os viajantes primeiro. Cursos sem vínculo podem ser removidos.
4. Uma evolução seria separar matrículas em tabela própria para guardar histórico e permitir múltiplos cursos, normalizar categorias/status e adicionar índices conforme o perfil de consultas. Uma busca `%termo%` geralmente não aproveita bem índices B-tree comuns.

## 3. Cinco regras de negócio

| Regra e justificativa | Arquivos/tabelas | Aplicação | Verificação |
|---|---|---|---|
| RN01 — Viajante só pode se matricular em curso existente; não há formação sem programa. | viajantes/formulario.php; viajantes, cursos | Lista de cursos, validação PHP e FK NOT NULL. | Enviar ID inexistente; deve ser rejeitado. |
| RN02 — Curso temporal precisa ter 40 a 5000 horas inteiras; evita programas inviáveis. | cursos/formulario.php; funcoes.php; cursos | Validação PHP e CHECK. | Tentar cadastrar com 39 horas. |
| RN03 — Ano de origem deve estar entre 1 e 9999; janela suportada pelo portal. | viajantes/formulario.php; funcoes.php; viajantes | Validação numérica e CHECK. | Tentar ano 10000. |
| RN04 — Cada viajante tem e-mail exclusivo para identificação de contato intertemporal. | viajantes/formulario.php; viajantes | Validação de formato, UNIQUE e mensagem de duplicidade. | Cadastrar duas pessoas com o mesmo e-mail. |
| RN05 — Curso com viajantes matriculados não pode ser excluído; preserva o vínculo acadêmico. | cursos/excluir.php; cursos, viajantes | FK ON DELETE RESTRICT, tratamento do erro 1451. | Tentar excluir um curso vinculado. |

## 4. Testes e auditoria

**Status:** os seis testes de integração abaixo são um roteiro a executar em um MySQL real; não há resultados inventados. Este ambiente de geração possui PHP CLI, mas não o driver pdo_mysql nem servidor MySQL. Os resultados locais disponíveis estão em [evidencias/validacoes.txt](evidencias/validacoes.txt), [evidencias/sintaxe.txt](evidencias/sintaxe.txt) e [evidencias/http.txt](evidencias/http.txt). Execute os testes na ordem e anexe os prints solicitados. Utilize um banco de demonstração, não dados reais.

| Teste | Ação | Esperado | Obtido | Evidência a salvar |
|---|---|---|---|---|
| T01 Cadastro curso | Criar Crononáutica Experimental, Engenharia, 120h. | Sucesso; novo curso aparece na consulta. | Pendente | evidencias/T01.png |
| T02 Cadastro viajante | Criar Luna Tempo, luna@example.test, 2145, Ativo, curso Crononáutica Experimental. | Sucesso; nome do curso aparece na listagem. | Pendente | evidencias/T02.png |
| T03 Edição | Editar Luna para Em missão e ano 2150. | Mesmo ID, campos atualizados. | Pendente | evidencias/T03.png |
| T04 Exclusão | Tentar apagar curso de Luna (bloqueado); confirmar exclusão de Luna e depois do curso (permitido). | FK bloqueia primeiro; registros desaparecem após as exclusões válidas. | Pendente | evidencias/T04-bloqueio.png e T04-sucesso.png |
| T05 Pesquisa/paginação | Cadastrar seis cursos de teste chamados Lab Temporal 01 a 06, categoria Engenharia, 120h; pesquisar Lab Temporal, filtrar Engenharia, ordenar A–Z, clicar Próxima. | 5 na primeira página e 1 na segunda; filtro e ordem preservados. | Pendente | evidencias/T05-p1.png e T05-p2.png |
| T06 Dados inválidos | Abrir cadastro de curso e enviar 39h; repetir desabilitando a validação HTML via DevTools (remova min) para testar o PHP. | PHP exibe erro, não insere registro. | Pendente | evidencias/T06.png |

Para capturar evidências no Windows, use Win+Shift+S, salve PNG na pasta indicada, informe resultado real (passou/falhou) e registre data/ambiente. Para comprovar persistência, execute SELECT no Workbench. Não marque aprovação sem executar.

### Desafio: possível falha

O painel não tem autenticação ou autorização. Qualquer pessoa que alcance o servidor pode editar e excluir dados; CSRF não substitui login. Solução: adicionar tabela de usuários administrativos, senhas com `password_hash()`/`password_verify()`, sessão autenticada, verificação de perfil antes das rotas e log de auditoria. Até lá, manter restrito ao computador local. Outra limitação é concorrência: duas edições simultâneas podem sobrescrever mudanças. Uma coluna `versao` com UPDATE condicionado e checagem de rowCount permitiria detectar conflito.

## 5. Análise crítica (respostas propostas para revisão individual)

1. A consulta paginada é a funcionalidade mais complexa: combina filtros, parâmetros, duas consultas (COUNT e SELECT), mapa de ordenação e preservação da URL. Revise com base na sua experiência real.
2. O principal risco de inconsistência é quebrar o vínculo viajante–curso; FK e RESTRICT mitigam. Concorrência ainda pode causar perda de atualizações.
3. PDO oferece uma interface para comunicação com bancos e tratamento de erros; prepared statements separam a estrutura SQL dos valores recebidos e evitam injeção por esses valores.
4. Separaria gradualmente controladores, repositórios de consultas e templates, adicionando testes de integração e autenticação. A estrutura atual prioriza os conteúdos da disciplina.
5. Adicionaria missões temporais. `missoes(id PK, titulo, destino_ano, data_prevista)` e `viajante_missao(viajante_id FK, missao_id FK, papel, PK composta)` representariam uma relação N:N. Regras de participação e transações precisariam ser definidas.

## 6. Entrega

Repositório deve conter código, SQL, README, esta documentação Markdown, os diagramas SVG e resultados reais dos testes. A publicação e os dados dos integrantes precisam ser concluídos pelo grupo. O tema, os valores e as regras foram propostos como base e podem ser alterados desde que código, SQL e documentação permaneçam consistentes.
