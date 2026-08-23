/** Dados de um produto recebido da API. */
type Produto = {
    produto_id: number;
    subcategoria_id: number;
    produto: string;
    preco: string;
    estoque: number;
    descricao: string | null;
    imagem: string | null;
    subcategoria: string;
    categoria: string;
    valor_estoque: string;
};
