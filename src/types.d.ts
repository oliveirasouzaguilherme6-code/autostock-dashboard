// Contrato dos dados enviados por api/listar.php.
type Produto = {
    id: number;
    categoria_id: number;
    subcategoria_id: number;
    produto: string;
    categoria: string;
    subcategoria: string;
    preco: number;
    estoque: number;
    valor_estoque: number;
    descricao: string | null;
    imagem: string | null;
};

type Categoria = { id: number; nome: string };
type Destaque = { nome: string; quantidade: number };
