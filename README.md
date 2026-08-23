# AutoStock

Dashboard simples para acompanhar o estoque de peças automotivas. O projeto usa MariaDB, PHP, TypeScript e Bootstrap.

## Funcionalidades

- quantidade de produtos cadastrados;
- valor total do estoque;
- aviso de produtos com estoque baixo;
- cadastro, edição e exclusão lógica de produtos;
- alteração de preço e quantidade;
- envio de fotos JPG, PNG ou WEBP de até 2 MB;
- página separada para cadastro e página para visualizar as peças;
- registro simples de venda de uma unidade;
- dashboard com peças cadastradas, estoque, vendas e valor total;
- tabela com categoria, subcategoria, preço e estoque;
- View, CTE e Trigger no MariaDB.

## Como executar

1. Inicie Apache e MySQL no XAMPP.
2. Importe `projeto3bimestre2026.sql.gz` no banco `projeto3bimestre2026`.
3. Execute `database/sprint1.sql` no DBeaver ou phpMyAdmin.
4. Execute `npm install` e `npm run build` na pasta do projeto.
5. Acesse `http://localhost/projeto3b/`.

## Estrutura

- `api.php`: consulta a View e devolve JSON;
- `index.html`: dashboard com os números;
- `cadastro.html`: formulário de cadastro;
- `produtos.html`: listagem, edição, venda e exclusão;
- `database/sprint1.sql`: alterações da Sprint 1;
- `src/dashboard.ts`: cálculos e atualização dos números;
- `src/cadastro.ts`: envio do formulário de cadastro;
- `src/produtos.ts`: listagem, edição, venda e exclusão;
- `src/types.ts`: tipo dos dados da API;
- `src/css/style.css`: estilos do projeto;
- `dist/`: arquivos JavaScript compilados.
- `uploads/`: fotos enviadas pelo cadastro.
