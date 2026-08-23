type Resumo = {
    total_produtos: string;
    total_unidades: string;
    valor_estoque: string;
    estoque_baixo: string;
    unidades_vendidas: number;
};

// Carrega os números principais
async function carregarResumo(): Promise<void> {
    const mensagem = document.getElementById('mensagem-dashboard');

    try {
        const [respostaResumo, respostaProdutos] = await Promise.all([
            fetch('api.php?recurso=resumo'),
            fetch('api.php')
        ]);

        if (!respostaResumo.ok || !respostaProdutos.ok) throw new Error();

        const resumo: Resumo = await respostaResumo.json();
        const produtos: Produto[] = await respostaProdutos.json();

        // Calcula os números diretamente do array usando reduce
        const totalUnidades = produtos.reduce((total, produto) => {
            return total + Number(produto.estoque);
        }, 0);

        const valorEstoque = produtos.reduce((total, produto) => {
            return total + Number(produto.valor_estoque);
        }, 0);

        preencherTexto('total-produtos', produtos.length.toString());
        preencherTexto('total-unidades', totalUnidades.toString());
        preencherTexto('unidades-vendidas', resumo.unidades_vendidas.toString());
        preencherTexto('valor-estoque', formatarValorDashboard(valorEstoque));

        if (mensagem) {
            mensagem.className = Number(resumo.estoque_baixo) > 0 ? 'alert alert-warning' : 'alert alert-success';
            mensagem.textContent = `${resumo.estoque_baixo} peça(s) com estoque baixo.`;
        }
    } catch {
        if (mensagem) {
            mensagem.className = 'alert alert-danger';
            mensagem.textContent = 'Não foi possível carregar o resumo.';
        }
    }
}

function preencherTexto(id: string, valor: string): void {
    const elemento = document.getElementById(id);
    if (elemento) elemento.textContent = valor;
}

function formatarValorDashboard(valor: number): string {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

document.addEventListener('DOMContentLoaded', carregarResumo);
