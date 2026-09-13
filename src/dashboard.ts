let produtos: Produto[] = [];

// O JSON chega como unknown: só usamos os dados depois da conferência.
function ehProduto(valor: unknown): valor is Produto {
    if (typeof valor !== 'object' || valor === null) return false;
    const registro = valor as Record<string, unknown>;
    const idValido = (id: unknown): boolean => typeof id === 'number' && Number.isInteger(id) && id > 0;
    const numeroValido = (numero: unknown): boolean => typeof numero === 'number' && Number.isFinite(numero) && numero >= 0;
    const textoOuNulo = (texto: unknown): boolean => texto === null || typeof texto === 'string';
    return idValido(registro.id) && idValido(registro.categoria_id) && idValido(registro.subcategoria_id)
        && typeof registro.produto === 'string' && typeof registro.categoria === 'string'
        && typeof registro.subcategoria === 'string' && numeroValido(registro.preco)
        && numeroValido(registro.estoque) && Number.isInteger(registro.estoque)
        && numeroValido(registro.valor_estoque) && textoOuNulo(registro.descricao) && textoOuNulo(registro.imagem);
}
function ehListaProdutos(valor: unknown): valor is Produto[] {
    return Array.isArray(valor) && valor.every(ehProduto);
}
function ehCategoria(valor: unknown): valor is Categoria {
    if (typeof valor !== 'object' || valor === null) return false;
    const registro = valor as Record<string, unknown>;
    return typeof registro.id === 'number' && Number.isInteger(registro.id) && registro.id > 0
        && typeof registro.nome === 'string';
}
function ehListaCategorias(valor: unknown): valor is Categoria[] {
    return Array.isArray(valor) && valor.every(ehCategoria);
}

function preencher(id: string, texto: string): void {
    const elemento = document.getElementById(id);
    if (elemento) elemento.textContent = texto;
}
function moeda(valor: number): string {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

// Primeira forma: async/await + try/catch.
async function carregarProdutos(): Promise<void> {
    const painel = document.getElementById('painel-dados');
    if (!painel || !painel.dataset.api) return;
    preencher('mensagem-dashboard', 'Carregando...');
    try {
        const resposta = await fetch(painel.dataset.api + '?recurso=dashboard');
        if (resposta.status === 401) { window.location.href = '../login/'; return; }
        if (!resposta.ok) throw new Error('Resposta HTTP ' + resposta.status);
        const dados: unknown = await resposta.json();
        if (!ehListaProdutos(dados)) throw new Error('Lista de produtos inválida.');
        produtos = dados;
        atualizarPainel();
        preencher('mensagem-dashboard', produtos.length ? '' : 'Nenhum produto cadastrado.');
    } catch (erro) {
        console.error('Erro ao carregar produtos:', erro);
        preencher('mensagem-dashboard', 'Não foi possível carregar os dados. Tente atualizar.');
    }
}

// Segunda forma: Promise + then/catch, usada para preencher o filtro.
function carregarCategorias(): Promise<void> {
    const painel = document.getElementById('painel-dados');
    const seletor = document.getElementById('filtro-categoria');
    if (!painel || !painel.dataset.api || !(seletor instanceof HTMLSelectElement)) return Promise.resolve();
    return fetch(painel.dataset.api + '?recurso=categorias')
        .then((resposta: Response): Promise<unknown> => {
            if (resposta.status === 401) { window.location.href = '../login/'; throw new Error('Sessão expirada.'); }
            if (!resposta.ok) throw new Error('Categorias indisponíveis.');
            return resposta.json();
        })
        .then((categorias: unknown): void => {
            if (!ehListaCategorias(categorias)) throw new Error('Lista de categorias inválida.');
            const selecionada = seletor.value;
            seletor.replaceChildren(new Option('Todas', '0'));
            for (const categoria of categorias) {
                seletor.add(new Option(categoria.nome, String(categoria.id)));
            }
            seletor.value = categorias.some((categoria: Categoria): boolean => String(categoria.id) === selecionada) ? selecionada : '0';
            seletor.disabled = false;
            preencher('mensagem-filtros', '');
            atualizarPainel();
        })
        .catch((erro: unknown): void => {
            console.error('Erro ao carregar categorias:', erro);
            preencher('mensagem-filtros', 'Não foi possível carregar as categorias.');
        });
}

// Ranking por contagem: categoria com mais produtos cadastrados.
function encontrarDestaque(lista: Produto[]): Destaque | null {
    const contagem: { [id: number]: number } = {};
    let maior = 0;
    let categoriaId = 0;
    for (const produto of lista) {
        const id = produto.categoria_id;
        contagem[id] = (contagem[id] ?? 0) + 1;
        if (contagem[id] > maior) { maior = contagem[id]; categoriaId = id; }
    }
    const encontrado = lista.find((produto: Produto): boolean => produto.categoria_id === categoriaId);
    return encontrado ? { nome: encontrado.categoria, quantidade: maior } : null;
}

function atualizarPainel(): void {
    const seletor = document.getElementById('filtro-categoria');
    const checkbox = document.getElementById('filtro-estoque');
    const categoriaId = seletor instanceof HTMLSelectElement ? Number(seletor.value) : 0;
    // filter seleciona os dados da categoria; reduce calcula os totais.
    const lista = produtos.filter((produto: Produto): boolean => categoriaId === 0 || produto.categoria_id === categoriaId);
    const baixos = lista.filter((produto: Produto): boolean => produto.estoque <= 10);
    const unidades = lista.reduce((soma: number, produto: Produto): number => soma + produto.estoque, 0);
    const centavos = lista.reduce((soma: number, produto: Produto): number => soma + Math.round(produto.preco * 100) * produto.estoque, 0);
    preencher('total-produtos', String(lista.length));
    preencher('total-unidades', String(unidades));
    preencher('valor-estoque', moeda(centavos / 100));
    preencher('estoque-baixo', String(baixos.length));
    const destaque = encontrarDestaque(produtos);
    preencher('destaque-categoria', destaque ? `Categoria com mais produtos no catálogo: ${destaque.nome} (${destaque.quantidade}).` : 'Nenhuma categoria em destaque.');
    mostrarTabela(checkbox instanceof HTMLInputElement && checkbox.checked ? baixos : lista);
}

function mostrarTabela(lista: Produto[]): void {
    const tabela = document.getElementById('tabela-produtos');
    if (!tabela) return;
    tabela.replaceChildren();
    // map prepara os textos da tabela sem mudar os produtos originais.
    const linhas = lista.map((produto: Produto): string[] => [produto.produto, produto.categoria,
        String(produto.estoque), moeda(produto.preco), moeda(Math.round(produto.preco * 100) * produto.estoque / 100)]);
    if (!linhas.length) linhas.push(['Nenhuma peça encontrada.']);
    for (const valores of linhas) {
        const linha = document.createElement('tr');
        for (const valor of valores) {
            const celula = document.createElement('td');
            if (valores.length === 1) celula.colSpan = 5;
            celula.textContent = valor;
            linha.appendChild(celula);
        }
        tabela.appendChild(linha);
    }
}

// Evita novas cargas enquanto produtos e categorias estão sendo atualizados.
async function atualizarDados(): Promise<void> {
    const botao = document.getElementById('atualizar-dashboard');
    if (!(botao instanceof HTMLButtonElement) || botao.disabled) return;
    botao.disabled = true;
    try {
        await Promise.all([carregarProdutos(), carregarCategorias()]);
    } finally {
        botao.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', (): void => {
    void atualizarDados();
    const categoria = document.getElementById('filtro-categoria');
    const estoque = document.getElementById('filtro-estoque');
    const atualizar = document.getElementById('atualizar-dashboard');
    if (categoria) categoria.addEventListener('change', atualizarPainel);
    if (estoque) estoque.addEventListener('change', atualizarPainel);
    if (atualizar) atualizar.addEventListener('click', (): void => { void atualizarDados(); });
});
