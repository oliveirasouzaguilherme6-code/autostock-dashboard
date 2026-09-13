# Guia final de entrega e apresentação

Revisão técnica realizada em 13/09/2026 com base nas duas rubricas recebidas. Os testes não garantem nota nem substituem a apresentação oral.

Última conferência: 28 PHP, TypeScript strict, 41 verificações funcionais e 30 testes do dashboard passaram. O SQL atual foi restaurado em banco vazio e comparado com todos os registros do banco principal; as consultas e os triggers com rollback passaram. Páginas antigas do catálogo agora são corrigidas e Atualizar impede cargas sobrepostas.

## Antes de apresentar

1. Inicie Apache e MySQL no XAMPP.
2. Abra `http://localhost/projeto3b/` e confirme que aparecem o banner e as peças.
3. Entre no Portal empresa com o e-mail cadastrado e sua senha. Confira o preenchimento automático do navegador. As credenciais da instalação local não ficam na documentação pública.
4. Abra o DBeaver na conexão MariaDB e atualize o banco `projeto3bimestre2026`.
5. Preencha na ficha da rubrica seu nome, link do GitHub e link do site, caso sejam exigidos. Confira a versão entregue em [autostock-dashboard](https://github.com/oliveirasouzaguilherme6-code/autostock-dashboard).

Links nesta máquina: site `http://localhost/projeto3b/`, Portal empresa `http://localhost/projeto3b/login/` e dashboard `http://localhost/projeto3b/dashboard/`. São endereços locais; não funcionam no computador do professor sem instalar o projeto ou hospedar o site.

No DBeaver: MariaDB, host `127.0.0.1`, porta `3306`, usuário `root`, senha vazia nesta instalação e banco `projeto3bimestre2026`. A conexão já foi testada; não precisa importar novamente. Expanda Bancos de dados → projeto3bimestre2026 → Tabelas. Não apague bancos de outros projetos nem as pastas de administração do DBeaver.

## Ordem sugerida para demonstrar

1. **Loja:** mostre a busca, os detalhes de uma peça e o botão que abre o WhatsApp. Explique que o site é um catálogo da Genilson - Parts, extensão da Genilson Pinturas, e que não registra vendas.
2. **Empresa e contato:** mostre a fachada, os dados reais e o formulário que prepara a mensagem para confirmação no WhatsApp.
3. **Portal empresa:** faça login e mostre os quatro indicadores do dashboard.
4. **TypeScript:** altere o filtro de categoria e marque estoque baixo. Explique `filter`, `reduce`, `map`, `find` e a contagem por categoria.
5. **CRUDs:** abra Produtos, Categorias e Subcategorias. Demonstre pelo menos um cadastro ou edição. Não altere os dados reais durante a explicação se não quiser restaurá-los depois.
6. **API:** com a sessão ativa, abra `api/listar.php?recurso=dashboard`. Explique o caminho banco → PDO → JSON → Fetch → TypeScript → DOM.
7. **DBeaver:** execute consultas de leitura de `database/testes.sql`. Mostre a view, uma CTE, a function e o `CALL` da procedure. O teste que altera estoque deve ser executado como bloco completo para chegar ao `ROLLBACK`. SELECT isolado: Ctrl+Enter; arquivo completo com delimitadores: Alt+X.

## O que explicar em uma frase

- **View:** reúne produto, subcategoria e categoria em uma consulta reutilizável.
- **CTE:** cria um resultado temporário para resumir categorias ou separar estoque baixo.
- **Function:** calcula preço multiplicado pela quantidade em estoque.
- **Procedure:** recebe busca, categoria, página e tamanho; o PHP chama com `CALL`.
- **Trigger:** corrige valores negativos antes de salvar e registra mudanças de estoque depois da atualização.
- **Prepared statement:** separa o comando SQL dos valores recebidos.
- **Sessão:** protege painel, CRUDs e API depois do login.
- **JSON:** transporta os dados da API para o TypeScript.
- **Async/await e Promise:** aguardam a API sem recarregar a página.

## Arquivos para entregar

- Projeto completo em `C:/xampp/htdocs/projeto3b`.
- Cópia privada do banco atual em `database/banco_completo.sql`, somente para uma instalação nova e vazia. Não publicar esse arquivo no GitHub.
- Scripts separados em `database/` para demonstrar cada recurso no DBeaver.
- Código TypeScript em `src/` e JavaScript compilado em `dist/`.

## Pendências que dependem do aluno

- Preencher nome completo e links pedidos na ficha.
- Confirmar se o professor exige hospedagem pública.
- Confirmar seu login com a senha atual antes de apresentar. A autenticação e os bloqueios foram testados com uma conta isolada, sem redefinir sua senha.
- O produto ativo é Para-choque dianteiro - Gol G5, com preço e estoque informados pelo proprietário. Falta cadastrar sua foto real; o site mostra "Foto não cadastrada". Os exemplos antigos continuam inativos.
- Treinar o roteiro. A implementação não substitui a explicação oral.
