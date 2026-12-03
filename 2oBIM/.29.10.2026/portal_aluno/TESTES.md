# Registro de testes — Portal do Aluno

Ambiente: PHP 8.4.24, servidor embutido local. Requisições HTTP reais (GET e POST) com manutenção do cookie de sessão; inspeção do HTML retornado e dos redirecionamentos. Não foi utilizado navegador gráfico ou XAMPP.

## Cenários obrigatórios

| Nº | Resultado observado | Situação |
| --- | --- | --- |
| 1 | Página inicial, links e componentes compartilhados. | Aprovado |
| 2 | Nome vazio: cadastro recusado. | Aprovado |
| 3 | E-mail sem @: cadastro recusado. | Aprovado |
| 4 | Idade zero: cadastro recusado. | Aprovado |
| 5 | Cadastro válido: mensagem de sucesso e os três dados exibidos. | Aprovado |
| 6 | Atualização e navegação: dados permanecem, confirmação desaparece. | Aprovado |
| 7 | Logout: redireciona para index e remove cadastro. | Aprovado |
| 8 | Nome com HTML: marcação escapada na resposta. | Aprovado |
| 9 | Erro: nome, e-mail inválido e idade preservados; dados temporários removidos após recuperação. | Aprovado |

## Testes complementares

| Nº | Resultado observado | Situação |
| --- | --- | --- |
| E1 | Acesso direto via GET: redirecionado ao cadastro. | Aprovado |
| E2 | Idades negativas, decimais, não numéricas, vazias; campos ausentes; prioridade e nome enviado como array. | Aprovado |
| E3 | Função bônus limpa os espaços do nome. | Aprovado |
| E4 | Funções auxiliares retornam os resultados esperados. | Aprovado |
| E5 | Aspas e caracteres HTML escapados no atributo value. | Aprovado |

## Verificação de sintaxe

- `cadastro.php`: sem erros de sintaxe.
- `includes/cabecalho.php`: sem erros de sintaxe.
- `includes/funcoes.php`: sem erros de sintaxe.
- `includes/rodape.php`: sem erros de sintaxe.
- `index.php`: sem erros de sintaxe.
- `logout.php`: sem erros de sintaxe.
- `processar_cadastro.php`: sem erros de sintaxe.
- `resultado.php`: sem erros de sintaxe.

**Conclusão:** 9/9 cenários obrigatórios aprovados, 5/5 verificações complementares aprovadas e 8/8 arquivos PHP sem erros de sintaxe. Nenhum aviso ou erro PHP identificado no log do servidor durante os testes.
