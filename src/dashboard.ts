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
        const resposta = await fetch('api.php?recurso=resumo');
        if (!resposta.ok) throw new Error();

        const resumo: Resumo = await resposta.json();
        preencherTexto('total-produtos', resumo.total_produtos);
        preencherTexto('total-unidades', resumo.total_unidades);
        preencherTexto('unidades-vendidas', resumo.unidades_vendidas.toString());
        preencherTexto('valor-estoque', formatarValorDashboard(Number(resumo.valor_estoque)));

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
