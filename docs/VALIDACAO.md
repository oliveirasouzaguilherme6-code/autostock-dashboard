# Validação atual do projeto

Verificação realizada em 13/09/2026. Testes técnicos no ambiente local, sem atribuição de nota ou garantia de ausência de erro em outros ambientes.

## Código e compilação

- 28 arquivos PHP passaram na verificação de sintaxe.
- TypeScript com `strict: true` passou sem erros.
- A compilação gera somente `dist/main.js` e `dist/dashboard.js`, ambos usados pelas páginas.
- O contrato de dados permanece em `src/types.d.ts`, que não gera JavaScript vazio.

## Navegação e segurança

- Início, catálogo, empresa, contato e login responderam HTTP 200.
- O dashboard sem sessão exibiu o login.
- A API sem sessão respondeu HTTP 401 com conteúdo JSON.
- Login, CRUDs e API continuam usando a mesma proteção de sessão.
- Banco SQL completo, configuração interna e arquivos de desenvolvimento responderam HTTP 403 pelo Apache.
- Bootstrap 5.3.3 é servido localmente; o layout não depende de internet/CDN.
- Catálogo, busca, empresa, contato e login foram inspecionados no navegador. Em 390 px, catálogo e contato ficaram sem rolagem horizontal. Não apareceram erros no console durante a navegação verificada.

## Testes funcionais isolados

- 41 verificações HTTP passaram em banco temporário separado, com 50 produtos e uma conta de teste. Nenhuma senha do proprietário foi alterada.
- Foram verificados login correto/incorreto, CSRF, sessão, logout, bloqueio após cinco tentativas e expiração do bloqueio.
- Os três CRUDs passaram em cadastro, edição e exclusão lógica. Vínculos ativos bloquearam exclusões de categoria/subcategoria.
- Produto com preço negativo foi rejeitado; upload inválido não salvou o cadastro; upload válido foi preservado na edição. Alteração de estoque gerou histórico.
- A API retornou os 50 produtos ao dashboard, paginação sem duplicar páginas, filtro/busca, arrays/objetos esperados e respostas 400/401/405.
- O formulário de contato só preparou a mensagem do WhatsApp, sem gravar contato ou enviar e-mail.
- Catálogo com página inexistente voltou à última página disponível, preservando a busca; resultado vazio voltou à página 1 sem loop.
- Minha conta exigiu a senha atual, rejeitou confirmação diferente, preservou o hash quando a nova senha ficou vazia e permitiu alterar a senha da conta de teste com confirmação correta.
- 30 verificações do JavaScript compilado passaram: campos JSON inválidos, números não finitos, arrays, quatro indicadores, ranking, filtros, resposta vazia, HTTP inválido e sessão expirada. O botão Atualizar ficou desabilitado até terminarem as duas cargas, ignorou cliques repetidos e voltou a funcionar depois de sucesso ou erro.
- Servidor, bancos e imagem criados para esses testes foram removidos ao final.

## Banco de dados

- O banco atual tem quatro categorias, sete subcategorias, nove produtos e um usuário. Uma categoria, uma subcategoria e um produto estão ativos; os exemplos antigos permanecem inativos.
- Nome, e-mail e hash atual do administrador foram preservados. Foram corrigidos textos com caracteres corrompidos e a escrita de "Para-choque", sem mudar preços, estoque, fotos ou estado ativo.
- `fn_valor_estoque`, `vw_produtos_estoque` e `sp_listar_produtos` foram instaladas.
- Os três triggers e `historico_estoque` foram confirmados.
- O histórico atual está vazio, pois ainda não houve alteração de estoque registrada nessa instalação. Não foram inventados registros para a apresentação.
- `database/banco_completo.sql` foi atualizado com os dados atuais e testado em banco temporário vazio. Todas as linhas das cinco tabelas foram comparadas com o banco atual, incluindo o hash; view, function, procedure e três triggers foram conferidos. O banco temporário foi removido.
- A conexão MariaDB no DBeaver executou SHOW FULL TABLES, SHOW TRIGGERS, SELECT de usuário e quantidade, `fn_valor_estoque(50, 3)` (150) e `CALL sp_listar_produtos('', 0, 1, 12)` (um produto ativo).
- Os sete scripts separados de estrutura/recursos foram instalados em MariaDB 10.4.32 do XAMPP pelo cliente nativo. Todas as consultas de `testes.sql`, inclusive alteração de estoque com rollback e SHOW CREATE TABLE do histórico, foram executadas na cópia restaurada, que permaneceu igual ao banco principal. MySQL 8 e instalação em outro computador não foram testados.
- Outros bancos visíveis no DBeaver não pertencem a este projeto e foram preservados.

## Limpeza realizada

- Código antigo do dashboard, CSS não usado, aliases, SQL legado e imagens duplicadas foram retirados. As cópias de recuperação ficam fora do projeto.
- `node_modules` não acompanha a entrega porque pode ser recriado com `npm install`. Os dois JavaScript compilados permanecem em `dist/`.
- Temporários desta revisão foram retirados da pasta de entrega; os testes ficaram em pasta privada de recuperação fora do projeto.
- Foi feito backup do banco antes da revisão e preservada a cópia SQL anterior.
- O SQL de exemplos antigos e o instalador duplicado não acompanham a entrega. Fotos vinculadas, cadastros, recursos SQL da rubrica, CRUDs e arquivos usados pelo navegador foram preservados.
- Depois da limpeza, os 28 PHP e TypeScript strict foram verificados novamente. Passaram 17 verificações HTTP, inclusive imagens, CSS/JavaScript locais, API protegida e bloqueio de PHP em uploads. A estrutura ficou sem pastas vazias (desconsiderando .git) e sem referências aos arquivos retirados.

## Revisão manual pendente

- Entrar com a senha atual do proprietário e conferir as páginas administrativas.
- Conferir o e-mail preenchido automaticamente pelo navegador.
- Cadastrar a foto real do Para-choque dianteiro - Gol G5 e confirmar seus dados antes de divulgar a loja.
- Conferir o repositório de entrega e preencher os links na ficha da rubrica.
- Confirmar necessidade de hospedagem pública e treinar a explicação oral.
