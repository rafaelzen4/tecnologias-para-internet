# Registro dos testes — Cadastro de Produtos

Ambiente: PHP 8.4.24, servidor HTTP embutido, requisições GET/POST automatizadas. A instalação possui PDO, mas nenhum driver PDO (inclusive pdo_mysql) ou servidor MySQL/MariaDB. Portanto, não foi possível testar a execução real do SQL. Para verificar a sequência de chamadas, foi usada uma cópia temporária de cadastro.php com uma conexão simulada que registra as chamadas e os argumentos. Essa simulação não integra o projeto entregue.

| Teste | Resultado |
| --- | --- |
| GET inicial sem conexão | Aprovado |
| Nome em branco e categoria vazia (casos separados) | Aprovado |
| Preço zero, negativo, não numérico, três casas decimais e acima da capacidade de DECIMAL(10,2) | Aprovado |
| Quantidade negativa, fracionária, ausente e acima do limite de INT | Aprovado |
| Nome e categoria acima de 150 caracteres | Aprovado |
| Todos os campos ausentes: quatro mensagens de erro | Aprovado |
| Preservação dos campos em todas as submissões inválidas testadas | Aprovado |
| Nenhuma chamada de conexão nas submissões inválidas | Aprovado com conexão instrumentada |
| Exibição segura de nome contendo HTML | Aprovado |
| Cadastro válido: textos sem espaços, preço com ponto, quantidade inteira e sequência prepare/bind/execute | Aprovado em simulação |
| Quantidade zero e preço 0.01 | Aprovado em simulação |
| Falha de conexão real por ausência de driver: mensagem genérica, campos preservados e sem mensagem de sucesso | Aprovado |
| Sintaxe dos dois arquivos PHP (php -l) | Aprovado |
| Importação do banco.sql e inserção real em MySQL/MariaDB | Pendente: ambiente sem driver/servidor |

## Teste de integração local

1. No XAMPP, inicie Apache e MySQL. Importe banco.sql no phpMyAdmin e confirme as credenciais em conexao.php.
2. Abra http://localhost/cadastro_produtos/cadastro.php.
3. Na aba SQL do phpMyAdmin, consulte `SELECT COUNT(*) FROM loja.produtos;` e anote o total inicial.
4. Envie nome e categoria vazios, preço zero e quantidade negativa. Corrija um campo por vez; enquanto houver erros, o total não deve mudar.
5. Envie Teclado Mecânico, Informática, 250,00 e 10. Confirme a mensagem de sucesso e execute `SELECT * FROM loja.produtos ORDER BY id DESC;`. Deve existir um novo registro com preço 250.00, quantidade 10 e ID automático.
6. Repita com quantidade zero e preço 0,01; verifique que o registro é aceito.
7. Teste o preço 1,234 e quantidade 1,5; ambos devem ser recusados, sem alteração no total.

Evite atualizar a página após um POST bem-sucedido: esta versão didática não implementa redirecionamento pós-envio nem proteção contra submissões duplicadas.
