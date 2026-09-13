# Checklist das rubricas

Revisão técnica em 13/09/2026. `[x]` indica implementação encontrada e evidências descritas abaixo; `[ ]` depende do aluno ou de validação externa. Este checklist não atribui nota.

## Banco de Dados Avançado

- [x] CTEs de resumo por categoria e estoque baixo em `database/ctes.sql`.
- [x] View unindo produto, subcategoria e categoria em `database/views.sql`.
- [x] Function `fn_valor_estoque` reutilizada pela view.
- [x] Procedure com busca, categoria e paginação em `database/procedures.sql`.
- [x] API chama a procedure com `CALL` e PDO preparado.
- [x] Triggers BEFORE INSERT, BEFORE UPDATE e AFTER UPDATE, com `OLD`/`NEW` e histórico.
- [x] Consultas de conferência e teste com `ROLLBACK` em `database/testes.sql`.

## Desenvolvimento Web Avançado

- [x] PHP puro, PDO, Bootstrap 5 local (layout sem CDN) e CSS complementar.
- [x] Templates reutilizáveis de cabeçalho, rodapé, formulário e grade de produtos.
- [x] Três CRUDs completos: produtos, categorias e subcategorias.
- [x] Validação de entradas, prepared statements, token de formulário e mensagens amigáveis.
- [x] Catálogo público com busca, detalhes e encaminhamento ao WhatsApp.
- [x] Catálogo corrige páginas antigas/inexistentes, preservando a busca.
- [x] Sem carrinho, checkout ou gravação de vendas pelo site.
- [x] Login obrigatório no dashboard, CRUDs e API; senha protegida por hash.

## Lógica Avançada e Tech Forge

- [x] Contrato do JSON em `src/types.d.ts`, com TypeScript `strict` e sem `any`.
- [x] `filter`, `reduce`, `map`, `find` e contagem por categoria usados no dashboard.
- [x] `async/await` com `try/catch` e Promise com `then/catch` em usos reais.
- [x] Respostas vazias, sessão expirada, HTTP inválido e JSON inesperado tratados.
- [x] Código TypeScript em `src/` e somente os JavaScript usados em `dist/`.
- [x] Dashboard com quatro indicadores, filtros e tabela compacta.
- [x] Atualizar aguarda produtos e categorias e bloqueia cliques repetidos durante a carga.

## Organização e limpeza

- [x] Removidos código antigo do dashboard, CSS duplicado, aliases de rotas, SQL legado, ZIPs de backup e renderizações temporárias.
- [x] Fotos duplicadas consolidadas em `uploads/`; o caminho equivalente foi atualizado no banco e na cópia completa.
- [x] `node_modules` retirado da pasta de entrega; `npm install` o recria quando necessário.
- [x] Arquivos temporários dos testes retirados da entrega; mantidos site, banco, compilação, documentação e apresentação.
- [x] Conexão e consultas de leitura verificadas na interface do DBeaver.
- [x] Retirados da entrega o SQL de exemplos antigos e o instalador combinado (cópia equivalente dos sete scripts separados); lista de imagens incorporada ao README. Cópias de recuperação ficaram fora do projeto.
- [x] Mantidos os arquivos necessários à execução, compilação, proteção, rubricas e apresentação; fotos e cadastros existentes preservados.
- [x] Repositório preparado com a estrutura atual; banco privado, backups, dependências e configurações locais não são versionados.

## Pendências reais

- [ ] Confirmar o login do proprietário com sua senha atual; ela não foi redefinida nesta revisão.
- [ ] Cadastrar a foto real do produto ativo e confirmar seus dados comerciais antes da divulgação.
- [ ] Preencher nome completo e links pedidos na ficha da rubrica.
- [ ] Confirmar se a entrega exige hospedagem pública.
- [ ] Treinar a explicação oral com `docs/ROTEIRO-ESTUDO.md`.

## Evidências atuais

- 28 arquivos PHP passaram no `php -l`.
- TypeScript `strict` passou sem emissão e compilou `dist/main.js` e `dist/dashboard.js`.
- Início, catálogo, empresa, contato, login e arquivos JavaScript responderam HTTP 200.
- Sem sessão, o dashboard encaminhou ao login e a API respondeu HTTP 401 em JSON.
- Banco atual: quatro categorias, sete subcategorias, nove produtos e um usuário; uma categoria, uma subcategoria e um produto ativos. Os exemplos antigos, fotos, preços, estoque e hash atual foram preservados.
- A instalação atual confirmou somente as cinco tabelas do projeto, uma view, uma function, uma procedure e três triggers.
- 41 verificações funcionais HTTP passaram em banco isolado: login, sessão, CSRF, três CRUDs, upload, exclusão lógica, API com 50 produtos, paginação, bloqueio por tentativas e Minha conta (incluindo senha vazia/nova/confirmação incorreta).
- 30 verificações do JavaScript compilado passaram: contrato JSON, arrays, indicadores, filtros, resposta vazia, erros HTTP, sessão expirada e controle de cargas/cliques repetidos em Atualizar.
- `database/banco_completo.sql` foi importado em banco temporário vazio e todas as linhas das cinco tabelas foram comparadas com o banco atual, incluindo o hash. View, function, procedure e três triggers foram conferidos. Os bancos temporários foram removidos.
- SHOW FULL TABLES, SHOW TRIGGERS, SELECT de usuário/quantidade, function e CALL foram executados no DBeaver sem erro.
- Catálogo, busca, empresa, contato e login foram inspecionados no navegador, inclusive em largura de celular. Não houve rolagem horizontal no teste de 390 px.
- Após a limpeza final, os 28 PHP e TypeScript strict passaram novamente; 17 verificações HTTP de páginas, imagens, CSS, JavaScript, sessão e bloqueios passaram. Não restaram referências aos três arquivos retirados nem pastas vazias na estrutura (fora dos metadados Git).
- Na última revisão, os scripts separados foram instalados em banco vazio e as consultas de `testes.sql`, incluindo o rollback e a estrutura do histórico, executaram na cópia restaurada. As linhas das cinco tabelas continuaram iguais ao banco principal, incluindo o hash. Apenas os bancos temporários foram removidos.
