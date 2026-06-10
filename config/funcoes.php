<?php

// 1. Validação de Regras de Negócio e Armazenamento Estruturado (Array)
function validarEFiltrarProdutos($produtosDoBanco) {
    if (empty($produtosDoBanco) || !is_array($produtosDoBanco)) {
        return [];
    }

    $produtosValidados = [];

    foreach ($produtosDoBanco as $produto) {
        $nome = isset($produto['nome']) ? $produto['nome'] : 'Produto Sem Nome';
        $preco = isset($produto['preco']) ? (float)$produto['preco'] : 0.0;
        $estoque = isset($produto['estoque']) ? (int)$produto['estoque'] : 0;
        $categoria = isset($produto['categoria']) ? $produto['categoria'] : 'racao_cachorro';
        
        // NOVO: Captura as novas colunas do banco
        $imagem = !empty($produto['imagem']) ? $produto['imagem'] : 'https://via.placeholder.com/150';
        $descricao = isset($produto['descricao']) ? $produto['descricao'] : 'Sem descrição disponível.';

        if ($preco >= 0 && !empty($nome)) {
            $produtosValidados[] = [
                'id' => isset($produto['id']) ? $produto['id'] : 0,
                'nome' => $nome,
                'preco' => $preco,
                'estoque' => $estoque,
                'categoria' => $categoria,
                'imagem' => $imagem,     // Repassa a imagem
                'descricao' => $descricao // Repassa a descrição
            ];
        }
    }

    return $produtosValidados;
}

function filtrarDisponiveis($listaProdutos) {
    $disponiveis = [];
    foreach ($listaProdutos as $prod) {
        if (isset($prod['estoque']) && $prod['estoque'] > 0) {
            $disponiveis[] = $prod;
        }
    }
    return $disponiveis;
}