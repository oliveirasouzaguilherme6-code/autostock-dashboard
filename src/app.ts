// Busca os produtos na API PHP
async function carregarDashboard(): Promise<void> {
    try {
        const resposta = await fetch('api.php');

        if (!resposta.ok) {
            throw new Error(`Erro na requisição: ${resposta.status}`);
        }

        const produtos: Produto[] = await resposta.json();
        atualizarCards(produtos);
        exibirTabela(produtos);
        mostrarAlerta(produtos);
    } catch (erro) {
        console.error('Erro ao carregar produtos:', erro);
        const alerta = document.getElementById('alerta-estoque');

        if (alerta) {
            alerta.className = 'alert alert-danger';
            alerta.textContent = 'Não foi possível carregar os produtos.';
        }
    }
}

// Calcula os números e atualiza os cards
function atualizarCards(produtos: Produto[]): void {
    const elTotal = document.getElementById('card-total-produtos');
    const elValor = document.getElementById('card-valor-estoque');
    const elBaixo = document.getElementById('card-estoque-baixo');

    if (produtos.length === 0) {
        if (elTotal) elTotal.textContent = '0';
        if (elValor) elValor.textContent = formatarMoeda(0);
        if (elBaixo) elBaixo.textContent = '0';
        return;
    }

    const valorTotal = produtos.reduce((total, produto) => {
        return total + Number(produto.valor_estoque);
    }, 0);

    const produtosBaixos = produtos.filter((produto) => produto.estoque <= 10);

    if (elTotal) elTotal.textContent = produtos.length.toString();
    if (elValor) elValor.textContent = formatarMoeda(valorTotal);
    if (elBaixo) elBaixo.textContent = produtosBaixos.length.toString();
}

// Mostra um aviso sobre a situação do estoque
function mostrarAlerta(produtos: Produto[]): void {
    const alerta = document.getElementById('alerta-estoque');
    if (!alerta) return;

    if (produtos.length === 0) {
        alerta.className = 'alert alert-secondary';
        alerta.textContent = 'Nenhum produto cadastrado.';
        return;
    }

    const produtosBaixos = produtos.filter((produto) => produto.estoque <= 10);

    if (produtosBaixos.length === 0) {
        alerta.className = 'alert alert-success';
        alerta.textContent = 'Todos os produtos estão com estoque normal.';
    } else {
        alerta.className = 'alert alert-warning';
        alerta.textContent = `${produtosBaixos.length} produto(s) com estoque baixo.`;
    }
}

// Preenche a tabela com os produtos
function exibirTabela(produtos: Produto[]): void {
    const tbody = document.getElementById('tabela-produtos-body');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (produtos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">Nenhum produto cadastrado.</td></tr>';
        return;
    }

    produtos.forEach((produto) => {
        const estoqueBaixo = produto.estoque <= 10;
        const situacao = estoqueBaixo ? 'Estoque baixo' : 'Estoque normal';
        const classeSituacao = estoqueBaixo ? 'text-danger' : 'text-success';
        const linha = document.createElement('tr');

        linha.innerHTML = `
            <td>#${produto.produto_id}</td>
            <td><strong>${produto.produto}</strong></td>
            <td>${produto.categoria}</td>
            <td>${produto.subcategoria}</td>
            <td>${formatarMoeda(Number(produto.preco))}</td>
            <td>${produto.estoque} un.</td>
            <td class="${classeSituacao}"><strong>${situacao}</strong></td>
        `;

        tbody.appendChild(linha);
    });
}

function formatarMoeda(valor: number): string {
    return valor.toLocaleString('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });
}

document.addEventListener('DOMContentLoaded', () => {
    carregarDashboard();
});
