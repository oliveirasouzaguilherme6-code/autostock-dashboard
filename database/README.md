# Banco no DBeaver

Banco: `projeto3bimestre2026`. Servidor testado: MariaDB 10.4.32 do XAMPP.
Conexão padrão: host `127.0.0.1`, porta `3306`, usuário `root`, senha vazia no XAMPP padrão. Se sua instalação usa outra configuração, ajuste também `includes/conexao.php`.

Nesta máquina, o banco e o administrador já estão instalados. Não importe novamente a cópia com dados.

## Cópia completa com os dados

Use **`banco_completo.sql`** para levar o sistema atual a uma instalação nova. Ele contém as cinco tabelas usadas pelo sistema (categoria, subcategoria, produto, usuario e historico_estoque), os cadastros atuais, o usuário com senha em hash, function, view, triggers, procedure, CTEs e consultas de conferência. Não inclui a tabela venda antiga, que não é usada pelo catálogo.

1. No DBeaver, conecte ao MariaDB do XAMPP: `127.0.0.1`, porta `3306`, usuário `root`, senha vazia nesta instalação.
2. **Nesta máquina:** selecione o banco `projeto3bimestre2026` e atualize a árvore da conexão. Não precisa importar novamente.
3. **Em outro servidor sem esse banco:** abra `banco_completo.sql`, selecione a conexão e execute o arquivo inteiro com Alt+X. Não use apenas Ctrl+Enter nas rotinas com DELIMITER.
4. Leve também a pasta do projeto: o SQL guarda os caminhos das fotos, não as imagens.

Esse arquivo é uma cópia da data indicada no início, não uma exportação automática futura. Ele não apaga registros nem redefine contas existentes; importar sobre tabelas preenchidas causa conflito de IDs. Por conter dados de acesso em hash, fica fora do Git. A senha atual foi preservada e não pode ser recuperada pelo hash. Não é necessário executar `criar-admin.php` depois dessa cópia completa, pois o administrador já está incluído.

O SQL foi organizado com CREATE TABLE, INSERT, SELECT e blocos curtos de rotinas.

## Ordem dos arquivos

Para uma instalação nova, escolha uma opção: `banco_completo.sql` para restaurar os dados atuais, OU os scripts separados abaixo para criar a estrutura sem cadastros. Não execute as duas opções nem importe a cópia sobre banco preenchido. Ao instalar só a estrutura, crie o administrador pelo terminal e cadastre as peças reais pelo painel.

| Ordem | Arquivo | Conteúdo |
|---|---|---|
| 1 | `banco.sql` | Banco, categorias, subcategorias e produtos |
| 2 | `login.sql` | Usuários com senha protegida e controle de tentativas |
| 3 | `functions.sql` | Função de cálculo de valor do estoque |
| 4 | `views.sql` | View unindo produto, subcategoria e categoria |
| 5 | `triggers.sql` | Valores positivos e histórico de mudanças no estoque |
| 6 | `procedures.sql` | Busca, filtro e paginação |
| Consulta | `ctes.sql` | Resumo por categoria e lista para reposição |
| Consulta | `testes.sql` | SELECT, CALL e teste de trigger com rollback |

Abra o SQL, associe o editor à conexão MariaDB e execute com **Execute SQL Script / Alt+X**. Execute na ordem, não em paralelo. Para SELECT isolado, selecione a consulta e use Ctrl+Enter.

Os arquivos de function, triggers e procedure usam `DELIMITER $$`. Execute cada arquivo **inteiro**, incluindo `DELIMITER $$`, `END$$` e `DELIMITER ;`. Não envie só uma linha de dentro do BEGIN/END. O editor precisa usar o dialeto MySQL/MariaDB e reconhecer os delimitadores nativos. Se sua configuração não reconhecer, use a execução nativa com o cliente MySQL do XAMPP.

O bloco de `testes.sql` que altera preço/estoque termina em `ROLLBACK`: execute o bloco completo para desfazer a alteração e sua auditoria.

## Login

Depois de `login.sql`, execute no terminal da pasta do projeto:

```powershell
C:\xampp\php\php.exe scripts\criar-admin.php
```

O PHP cria o primeiro administrador e mostra o acesso. A coluna `senha` recebe um hash de `password_hash()`, nunca texto puro. O login compara a senha digitada com `password_verify()`. O script só funciona pelo terminal e não redefine contas existentes.

Para conferir usuários sem expor hashes:

```sql
SELECT id, nome, email, ativo FROM usuario;
```

## Relações e recursos

- Categoria 1:N subcategoria; subcategoria 1:N produto; produto 1:N histórico de estoque.
- A view organiza os dados e chama `fn_valor_estoque(preco, quantidade)`.
- `sp_listar_produtos` recebe busca, categoria, página e tamanho. A API faz CALL por PDO.
- A primeira CTE resume categorias; a segunda lista peças com até dez unidades.
- BEFORE UPDATE normaliza valores; AFTER UPDATE registra OLD/NEW no histórico.
- O sistema exclui logicamente com `ativo = 0`; vínculos ativos bloqueiam exclusões de categorias e subcategorias.

Os scripts separados de estrutura preservam tabelas e dados existentes; a cópia completa com INSERTs é somente para banco vazio. O catálogo atual não possui tabela ou gravação de vendas; o atendimento termina no WhatsApp.

Os arquivos de exemplos antigos e a cópia combinada dos scripts foram retirados da entrega. Os scripts separados identificam cada recurso da rubrica, e `banco_completo.sql` reúne estrutura e dados para transferência.

A sintaxe foi preparada para MariaDB 10.4+ e MySQL 8.0+, mas os testes foram em MariaDB. Em 13/09/2026, a conexão e as consultas SHOW FULL TABLES, SHOW TRIGGERS, SELECT, function e CALL foram executadas na interface do DBeaver. A instalação completa e a restauração da cópia foram testadas em bancos temporários vazios pelo cliente nativo do MariaDB; um servidor MySQL 8 não foi testado.

O banco atual tem quatro categorias, sete subcategorias e nove produtos, com uma categoria, uma subcategoria e um produto ativos. Os exemplos antigos foram preservados inativos. Outros bancos que aparecem no DBeaver pertencem a conexões/projetos separados e não foram apagados.

Na última conferência, os scripts separados foram instalados em banco temporário vazio. A cópia completa e todas as consultas de `testes.sql` passaram em uma segunda cópia temporária; depois do rollback, todas as linhas das cinco tabelas ficaram iguais às do banco principal, incluindo a senha em hash. Os dois bancos temporários foram removidos, sem alterar seus cadastros.

Referência: [execução SQL no DBeaver](https://dbeaver.com/docs/dbeaver/SQL-Execution/).
