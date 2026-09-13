# Genilson - Parts

Projeto acadêmico de catálogo de peças automotivas, extensão da Genilson Pinturas. O cliente consulta a peça e continua o atendimento pelo WhatsApp. Não há carrinho, checkout ou registro de vendas.

## Recursos

- Catálogo com busca, detalhes e fotos das peças.
- Portal empresa com sessão PHP e senha protegida por hash.
- CRUDs de produtos, categorias e subcategorias, com validação e exclusão lógica.
- Dashboard com quatro indicadores, filtros e cálculos de arrays em TypeScript.
- API com PDO e chamada de procedure; SQL com view, function, CTEs e três triggers.

Tecnologias: PHP puro, PDO, MariaDB, Bootstrap 5, CSS e TypeScript com `strict: true`. O Bootstrap está no projeto; o layout não depende de CDN.

## Executar no XAMPP

1. Coloque o projeto em `C:/xampp/htdocs/projeto3b` e inicie Apache e MySQL.
2. Em um banco novo, execute os scripts na ordem de [database/README.md](database/README.md). O GitHub contém a estrutura SQL, sem os dados e a conta do administrador da instalação local.
3. Confira a conexão em `includes/conexao.php`: host `127.0.0.1`, porta `3306`, banco `projeto3bimestre2026`, usuário `root` e senha vazia no XAMPP padrão.
4. Crie o primeiro administrador pelo terminal:

```powershell
C:\xampp\php\php.exe scripts\criar-admin.php
```

Guarde o acesso mostrado pelo comando. Se já existir administrador, ele não altera a senha. Cadastre categorias, subcategorias e produtos pelo painel.

- Site: [localhost/projeto3b](http://localhost/projeto3b/)
- Portal empresa: [localhost/projeto3b/login](http://localhost/projeto3b/login/)
- Dashboard: [localhost/projeto3b/dashboard](http://localhost/projeto3b/dashboard/)

Esses endereços são locais, não uma hospedagem pública. Para restaurar os dados da instalação original, use a cópia privada `database/banco_completo.sql` em banco vazio; ela não está no GitHub. Não importe essa cópia sobre um banco preenchido.

## Compilar o TypeScript

Com Node.js e npm instalados:

```bash
npm install
npm run build
```

Edite `src/`; o navegador executa `dist/`. `npm run check` verifica os tipos sem gerar arquivos.

## Estrutura

| Pasta | Uso |
|---|---|
| `pages/` | Catálogo, detalhes, empresa e contato |
| `login/` | Entrada e saída da sessão |
| `admin/` | Três CRUDs |
| `dashboard/` | Painel de estoque |
| `api/` | Consultas JSON protegidas por login |
| `includes/` | Conexão, autenticação, funções e templates |
| `assets/` | Estilos, Bootstrap e imagens da empresa |
| `uploads/` | Fotos vinculadas aos produtos |
| `src/` e `dist/` | TypeScript e JavaScript compilado |
| `database/` | Estrutura SQL, recursos e consultas de teste |
| `scripts/` | Criação do primeiro administrador |
| `docs/` | Rubricas, testes e roteiro de apresentação |

O banner aparece no início, a fachada na página Empresa e a logo adaptada nos cabeçalhos. A logo original e a licença do Bootstrap foram preservadas. O formulário de contato apenas prepara uma mensagem para confirmação no WhatsApp: não envia e-mail nem salva contatos.

## Apresentação

- [Checklist das rubricas](docs/CHECKLIST-RUBRICAS.md)
- [Roteiro de estudo](docs/ROTEIRO-ESTUDO.md)
- [Guia de entrega](docs/ENTREGA-FINAL.md)
- [Testes realizados](docs/VALIDACAO.md)
