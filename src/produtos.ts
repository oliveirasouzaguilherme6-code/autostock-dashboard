let listaProdutos: Produto[] = [];

// Busca e mostra todas as peças
async function carregarProdutos(): Promise<void> {
    const mensagem = document.getElementById('mensagem-produtos');

    try {
        const resposta = await fetch('api.php');
        if (!resposta.ok) throw new Error();

        listaProdutos = await resposta.json();
        montarTabela(listaProdutos);

        if (mensagem) {
            mensagem.className = 'alert alert-light';
            mensagem.textContent = `${listaProdutos.length} peça(s) cadastrada(s).`;
        }
    } catch {
        if (mensagem) {
            mensagem.className = 'alert alert-danger';
            mensagem.textContent = 'Não foi possível carregar as peças.';
        }
    }
}

function montarTabela(produtos: Produto[]): void {
    const tabela = document.getElementById('tabela-pecas');
    if (!tabela) return;

    if (produtos.length === 0) {
        tabela.innerHTML = '<tr><td colspan="6" class="text-center">Nenhuma peça cadastrada.</td></tr>';
        return;
    }

    tabela.innerHTML = produtos.map((produto) => {
        const foto = produto.imagem
            ? `<img src="${produto.imagem}" class="foto-peca" alt="${produto.produto}">`
            : '<span class="sem-foto">Sem foto</span>';

        return `<tr>
            <td>${foto}</td><td><strong>${produto.produto}</strong></td>
            <td>${produto.subcategoria}</td><td>${formatarValorProdutos(Number(produto.preco))}</td>
            <td>${produto.estoque}</td><td>
                <button class="btn btn-sm btn-success" onclick="venderProduto(${produto.produto_id})">Vender 1</button>
                <button class="btn btn-sm btn-outline-primary" onclick="abrirEdicao(${produto.produto_id})">Editar</button>
                <button class="btn btn-sm btn-outline-danger" onclick="excluirProduto(${produto.produto_id})">Excluir</button>
            </td></tr>`;
    }).join('');
}

function abrirEdicao(id: number): void {
    const produto = listaProdutos.find((item) => item.produto_id === id);
    if (!produto) return;

    definirCampo('editar-id', produto.produto_id.toString());
    definirCampo('editar-nome', produto.produto);
    definirCampo('editar-tipo', produto.subcategoria_id.toString());
    definirCampo('editar-preco', produto.preco);
    definirCampo('editar-estoque', produto.estoque.toString());
    definirCampo('editar-descricao', produto.descricao ?? '');
    document.getElementById('area-edicao')?.classList.remove('d-none');
}

async function venderProduto(id: number): Promise<void> {
    if (confirm('Registrar a venda de uma unidade?')) await enviarAcao('vender', id);
}

async function excluirProduto(id: number): Promise<void> {
    if (confirm('Deseja excluir esta peça?')) await enviarAcao('excluir', id);
}

async function enviarAcao(acao: string, id: number): Promise<void> {
    const dados = new FormData();
    dados.append('acao', acao);
    dados.append('id', id.toString());
    await enviarProdutos(dados);
}

async function enviarProdutos(dados: FormData): Promise<void> {
    const mensagem = document.getElementById('mensagem-produtos');

    try {
        const resposta = await fetch('api.php', { method: 'POST', body: dados });
        const resultado: { message?: string; error?: string } = await resposta.json();
        if (!resposta.ok) throw new Error(resultado.error);

        if (mensagem) {
            mensagem.className = 'alert alert-success';
            mensagem.textContent = resultado.message ?? 'Operação concluída.';
        }
        document.getElementById('area-edicao')?.classList.add('d-none');
        await carregarProdutos();
    } catch (erro) {
        if (mensagem) {
            mensagem.className = 'alert alert-danger';
            mensagem.textContent = erro instanceof Error ? erro.message : 'Erro inesperado.';
        }
    }
}

function definirCampo(id: string, valor: string): void {
    const campo = document.getElementById(id) as HTMLInputElement | HTMLSelectElement | null;
    if (campo) campo.value = valor;
}

function formatarValorProdutos(valor: number): string {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formulario-edicao') as HTMLFormElement | null;
    formulario?.addEventListener('submit', async (evento) => {
        evento.preventDefault();
        const dados = new FormData(formulario);
        dados.append('acao', 'editar');
        await enviarProdutos(dados);
    });
    carregarProdutos();
});
