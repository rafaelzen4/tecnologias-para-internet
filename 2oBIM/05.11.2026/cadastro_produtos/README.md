# Cadastro de Produtos — PHP + PDO

Projeto didático sem frameworks, destinado a PHP 7.4+ com pdo_mysql e MySQL 8.0.16+ ou MariaDB moderno (para aplicar também as restrições CHECK).

## Arquivos
- cadastro.php: formulário, tratamento, validação e INSERT parametrizado.
- conexao.php: configuração e função de conexão PDO.
- banco.sql: criação do banco loja e da tabela produtos.
- TESTES.md: testes realizados e procedimento de integração pendente.

## Execução no XAMPP
1. Extraia a pasta cadastro_produtos para C:\xampp\htdocs.
2. Inicie Apache e MySQL.
3. Abra http://localhost/phpmyadmin/ e importe banco.sql na opção Importar.
4. Ajuste host, banco, usuário e senha em conexao.php se necessário. A configuração root sem senha é apenas para um ambiente local de estudo.
5. Abra http://localhost/cadastro_produtos/cadastro.php.

## Decisões de implementação
- Todos os quatro campos são obrigatórios; estoque zero é aceito.
- Preço aceita vírgula ou ponto, sem separador de milhar, até duas casas decimais e oito dígitos inteiros. É enviado como string decimal ao PDO para não converter dinheiro em ponto flutuante na gravação.
- Quantidade é um inteiro de 0 a 2147483647, compatível com INT. Nome e categoria têm limite de 150 caracteres, conforme a tabela.
- Campos originais permanecem visíveis em caso de erro. Depois do sucesso, ficam vazios.
- Todos os erros de validação são mostrados juntos. A conexão só é aberta quando a lista de erros está vazia.
- O banco também possui restrições CHECK como defesa adicional. Não substituem as validações PHP.
- Este é um exercício local, sem autenticação, proteção CSRF ou prevenção de envio duplicado. Não deve ser publicado como aplicação de produção sem essas melhorias.
