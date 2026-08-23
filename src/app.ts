let produtosAtuais: Produto[] = [];

// Busca os produtos na API
async function carregarDashboard(): Promise<void> {
    try {
        const resposta = await fetch('api.php');
        if (!resposta.ok) throw new Error('Erro ao carregar produtos.');

        produtosAtuais = await resposta.json();
        atualizarCards(produtosAtuais);
        exibirTabela(produtosAtuais);
        mostrarAlertaEstoque(produtosAtuais);
    } catch (erro) {
        mostrarMensagem('Não foi possível carregar os produtos.', 'danger');
    }
}

// Calcula os números dos cards
function atualizarCards(produtos: Produto[]): void {
    const elTotal = document.getElementById('card-total-produtos');
    const elValor = document.getElementById('card-valor-estoque');
    const elBaixo = document.getElementById('card-estoque-baixo');

    const valorTotal = produtos.reduce((total, produto) => {
        return total + Number(produto.valor_estoque);
    }, 0);

    const produtosBaixos = produtos.filter((produto) => produto.estoque <= 10);

    if (elTotal) elTotal.textContent = produtos.length.toString();
    if (elValor) elValor.textContent = formatarMoeda(valorTotal);
    if (elBaixo) elBaixo.textContent = produtosBaixos.length.toString();
}

// Mostra o aviso de estoque baixo
function mostrarAlertaEstoque(produtos: Produto[]): void {
    if (produtos.length === 0) {
        mostrarMensagem('Nenhum produto cadastrado.', 'secondary');
        return;
    }

    const totalBaixos = produtos.filter((produto) => produto.estoque <= 10).length;
    const texto = totalBaixos > 0
        ? `${totalBaixos} produto(s) com estoque baixo.`
        : 'Todos os produtos estão com estoque normal.';

    mostrarMensagem(texto, totalBaixos > 0 ? 'warning' : 'success');
}

// Preenche a tabela
function exibirTabela(produtos: Produto[]): void {
    const tbody = document.getElementById('tabela-produtos-body');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (produtos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4">Nenhum produto cadastrado.</td></tr>';
        return;
    }

    produtos.forEach((produto) => {
        const linha = document.createElement('tr');
        const foto = produto.imagem
            ? `<img src="${produto.imagem}" alt="${produto.produto}" class="foto-produto">`
            : '<span class="sem-foto">Sem foto</span>';

        linha.innerHTML = `
            <td>${foto}</td>
            <td><strong>${produto.produto}</strong></td>
            <td>${produto.categoria}</td>
            <td>${formatarMoeda(Number(produto.preco))}</td>
            <td>${produto.estoque}</td>
            <td>${formatarMoeda(Number(produto.valor_estoque))}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="editarProduto(${produto.produto_id})">Editar</button>
                <button class="btn btn-sm btn-outline-danger" onclick="excluirProduto(${produto.produto_id})">Excluir</button>
            </td>
        `;

        tbody.appendChild(linha);
    });
}

// Coloca os dados do produto no formulário
function editarProduto(id: number): void {
    const produto = produtosAtuais.find((item) => item.produto_id === id);
    if (!produto) return;

    preencherCampo('produto-id', produto.produto_id.toString());
    preencherCampo('nome', produto.produto);
    preencherCampo('subcategoria-id', produto.subcategoria_id.toString());
    preencherCampo('preco', produto.preco);
    preencherCampo('estoque', produto.estoque.toString());
    preencherCampo('descricao', produto.descricao ?? '');

    const titulo = document.getElementById('titulo-formulario');
    const botao = document.getElementById('botao-salvar');
    if (titulo) titulo.textContent = 'Editar produto';
    if (botao) botao.textContent = 'Salvar alterações';

    document.getElementById('formulario-produto')?.scrollIntoView({ behavior: 'smooth' });
}

// Limpa os campos para um cadastro novo
function limparFormulario(): void {
    const formulario = document.getElementById('formulario-produto') as HTMLFormElement | null;
    formulario?.reset();
    preencherCampo('produto-id', '');

    const titulo = document.getElementById('titulo-formulario');
    const botao = document.getElementById('botao-salvar');
    if (titulo) titulo.textContent = 'Cadastrar produto';
    if (botao) botao.textContent = 'Cadastrar';
}

// Desativa o produto depois da confirmação
async function excluirProduto(id: number): Promise<void> {
    if (!confirm('Deseja realmente excluir este produto?')) return;

    const dados = new FormData();
    dados.append('acao', 'excluir');
    dados.append('id', id.toString());
    await enviarFormulario(dados);
}

// Envia o formulário para o PHP
async function enviarFormulario(dados: FormData): Promise<void> {
    try {
        const resposta = await fetch('api.php', { method: 'POST', body: dados });
        const resultado: { message?: string; error?: string } = await resposta.json();

        if (!resposta.ok) throw new Error(resultado.error ?? 'Não foi possível salvar.');

        mostrarMensagem(resultado.message ?? 'Operação concluída.', 'success');
        limparFormulario();
        await carregarDashboard();
    } catch (erro) {
        const mensagem = erro instanceof Error ? erro.message : 'Erro inesperado.';
        mostrarMensagem(mensagem, 'danger');
    }
}

function preencherCampo(id: string, valor: string): void {
    const campo = document.getElementById(id) as HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement | null;
    if (campo) campo.value = valor;
}

function mostrarMensagem(texto: string, tipo: string): void {
    const alerta = document.getElementById('mensagem-sistema');
    if (alerta) {
        alerta.className = `alert alert-${tipo}`;
        alerta.textContent = texto;
    }
}

function formatarMoeda(valor: number): string {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formulario-produto') as HTMLFormElement | null;

    formulario?.addEventListener('submit', async (evento) => {
        evento.preventDefault();
        const dados = new FormData(formulario);
        const id = dados.get('id')?.toString();
        dados.append('acao', id ? 'editar' : 'cadastrar');
        await enviarFormulario(dados);
    });

    carregarDashboard();
});
