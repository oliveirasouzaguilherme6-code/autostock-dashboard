# Roteiro curto para estudar

## 1. Site público

`index.php` abre o catálogo. O PHP busca as peças e monta o HTML. O botão de WhatsApp usa o telefone da empresa e o nome da peça; ele abre a conversa, mas não envia a mensagem sozinho e não registra venda.

`includes/header.php` e `footer.php` são reaproveitados. Bootstrap cuida dos formulários, cards e tabelas. O CSS próprio só complementa.

## 2. Login

1. O formulário em `login/index.php` recebe e-mail e senha via POST.
2. PDO busca o usuário pelo e-mail usando um parâmetro `?`.
3. `password_verify()` compara a senha digitada com o hash salvo no banco.
4. Se estiver correta, o PHP renova o ID da sessão e guarda o ID do usuário.
5. `exigirLogin()` verifica a sessão antes de abrir o painel, os CRUDs ou a API.
6. **Sair** apaga a sessão. Sem login, a API retorna 401; as páginas encaminham para Entrar.

`password_hash()` é usado ao criar a conta ou alterar a senha em Minha conta. Não guardamos a senha em texto puro. O token do formulário impede alterações enviadas por outra página usando a sessão do visitante.

## 3. Três CRUDs

Categorias → subcategorias → produtos. Cadastre nessa ordem. Edite os nomes e observe a listagem. Tente excluir uma categoria com subcategoria ativa: o sistema bloqueia. A exclusão de produto usa `ativo = 0` para preservar os vínculos.

Leia primeiro `admin/categorias/index.php`, depois subcategorias e produtos. A conexão fica em `includes/conexao.php`; as entradas são validadas antes de `prepare()` e `execute()`.

## 4. Banco pelo DBeaver

Siga a ordem de `database/README.md`.

- VIEW: junta dados de três tabelas.
- FUNCTION: calcula preço × quantidade.
- CTE: dá nome a uma consulta intermediária para resumir categorias ou listar estoque baixo.
- PROCEDURE: recebe busca, categoria, página e tamanho. Retorna produtos e total.
- TRIGGER BEFORE: padroniza valores antes de salvar.
- TRIGGER AFTER: registra mudança de estoque. OLD é antes; NEW é depois.

Execute os testes com SELECT e CALL. No teste de alteração, inclua o ROLLBACK para restaurar os dados.

## 5. API e TypeScript

```text
Banco → CALL da procedure → PDO → array PHP → json_encode → JSON
      → fetch → response.json (unknown) → validação → Produto[] → cálculos → DOM
```

O PHP converte preço em número e mantém descrição/imagem como texto ou null. O TypeScript confere os campos recebidos antes dos cálculos. Confira isso em `src/types.d.ts` e nas funções de validação de `src/dashboard.ts`. A API do dashboard busca todas as páginas da procedure, não apenas as primeiras peças.

`carregarProdutos()` usa async/await + try/catch. `carregarCategorias()` usa Promise + then/catch. São duas formas de esperar a resposta sem recarregar a página.

`atualizarDados()` usa `Promise.all` para esperar as duas consultas e libera o botão no `finally`. Assim, clicar várias vezes não dispara cargas sobrepostas.

Em `src/dashboard.ts`:

- filter: seleciona categoria e estoque baixo;
- reduce: soma unidades e valor do estoque;
- map: prepara os textos da tabela;
- contagem por ID: encontra a categoria com mais produtos;
- find: encontra o nome da categoria em destaque;
- textContent: coloca texto na página sem interpretar HTML.

O destaque considera o catálogo inteiro. O filtro altera os quatro indicadores; o checkbox altera só a tabela. Em empate no ranking, permanece a categoria que atingiu primeiro a maior contagem na ordem dos produtos.

## 6. Compilação e apresentação

Edite src e execute `npm run build` (ou `npx tsc`). O navegador carrega dist. `strict: true` faz o compilador cobrar os tipos.

Na apresentação, mostre o catálogo, o link do WhatsApp sem enviar mensagem, o login, um cadastro e o dashboard. Abra a API depois de entrar. Explique um SELECT, uma CTE, uma function e o CALL da procedure. Use o checklist para conferir os requisitos antes de entregar.
