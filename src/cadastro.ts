// Envia uma nova peça para a API
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formulario-cadastro') as HTMLFormElement | null;
    const mensagem = document.getElementById('mensagem-cadastro');

    formulario?.addEventListener('submit', async (evento) => {
        evento.preventDefault();
        const dados = new FormData(formulario);
        dados.append('acao', 'cadastrar');

        try {
            const resposta = await fetch('api.php', { method: 'POST', body: dados });
            const resultado: { message?: string; error?: string } = await resposta.json();
            if (!resposta.ok) throw new Error(resultado.error);

            if (mensagem) {
                mensagem.className = 'alert alert-success';
                mensagem.textContent = resultado.message ?? 'Peça cadastrada.';
            }
            formulario.reset();
        } catch (erro) {
            if (mensagem) {
                mensagem.className = 'alert alert-danger';
                mensagem.textContent = erro instanceof Error ? erro.message : 'Erro no cadastro.';
            }
        }
    });
});
