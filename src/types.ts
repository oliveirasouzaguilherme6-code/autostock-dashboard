/** Tipo que representa um produto recebido da API. */
type Produto = {
    produto_id: number;
    produto: string;
    preco: string;
    estoque: number;
    subcategoria: string;
    categoria: string;
    valor_estoque: string;
};
