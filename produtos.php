<?php 
require_once 'config/conexao.php'; 
require_once 'config/funcoes.php';

// Pegar os dados direto do Banco de Dados Real
try {
    $stmt = $pdo->query("SELECT * FROM produtos");
    $dadosDoBanco = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Erro ao buscar produtos no banco de dados: " . $e->getMessage());
}

// Adaptação automática caso o nome da coluna de quantidade mude
foreach ($dadosDoBanco as $key => $produto) {
    if (!isset($produto['estoque'])) {
        foreach ($produto as $coluna => $valor) {
            if ($coluna != 'id' && $coluna != 'nome' && $coluna != 'preco' && is_numeric($valor)) {
                $dadosDoBanco[$key]['estoque'] = $valor;
            }
        }
    }
}

// Valida e filtra a estrutura padrão dos produtos
$produtosLimpos = validarEFiltrarProdutos($dadosDoBanco);

// CAPTURA A PESQUISA DA BARRA PRETA (Se houver)
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

// LÓGICA DE CATEGORIAS (Padrão: racao_cachorro)
$categoriaSelecionada = isset($_GET['cat']) ? $_GET['cat'] : 'racao_cachorro';

$produtosFiltrados = [];
foreach ($produtosLimpos as $prod) {
    $catProduto = isset($prod['categoria']) ? strtolower($prod['categoria']) : 'racao_cachorro';
    
    // Se o usuário buscou algo na barra preta, filtra por nome
    if (!empty($busca)) {
        if (stripos($prod['nome'], $busca) !== false) {
            $produtosFiltrados[] = $prod;
        }
    } else {
        // Se não buscou nada, filtra normalmente pela aba de categoria clicada
        if ($catProduto === strtolower($categoriaSelecionada)) {
            $produtosFiltrados[] = $prod;
        }
    }
}

include_once 'templete/header.php';

// O NÚMERO CONFIGURADO DO CLIENTE TOTALMENTE LIMPO
$numero_whatsapp = "5544999029130"; 
?>

<div class="container my-5">
    
    <div class="mb-4">
        <a href="index.php" class="btn btn-outline-danger btn-sm fw-bold">
            ← Voltar para o Início
        </a>
    </div>
    
    <h1 class="text-danger mb-4 fw-bold">
        <?= !empty($busca) ? "Resultados para: '" . htmlspecialchars($busca) . "'" : "Nossos Produtos" ?>
    </h1>

    <?php if (empty($busca)): ?>
    <ul class="nav nav-tabs mb-4 fw-bold">
        <li class="nav-item">
            <a class="nav-link text-dark <?= $categoriaSelecionada == 'racao_cachorro' ? 'active bg-warning text-white' : '' ?>" href="produtos.php?cat=racao_cachorro">🐶 Rações Cachorro</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-dark <?= $categoriaSelecionada == 'racao_gato' ? 'active bg-warning text-white' : '' ?>" href="produtos.php?cat=racao_gato">🐱 Rações Gatos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-dark <?= $categoriaSelecionada == 'racao_cavalo' ? 'active bg-warning text-white' : '' ?>" href="produtos.php?cat=racao_cavalo">🐴 Rações Cavalo</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-dark <?= $categoriaSelecionada == 'aves' ? 'active bg-warning text-white' : '' ?>" href="produtos.php?cat=aves">🦜 Aves</a>
        </li>
    </ul>
    <?php else: ?>
        <div class="mb-4">
            <a href="produtos.php" class="btn btn-secondary btn-sm">Limpar Busca / Ver Categorias</a>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if (empty($produtosFiltrados)): ?>
            <div class="col-12 text-center my-5 text-muted">
                <h5>Nenhum produto encontrado.</h5>
            </div>
        <?php else: ?>
            <?php foreach ($produtosFiltrados as $produto): 
                // Monta o texto dinâmico para o WhatsApp com o nome do produto específico e preço formatado
                $precoFormatado = "R$ " . number_format($produto['preco'], 2, ',', '.');
                $texto_whats = urlencode("Olá! Vi no site e gostaria de comprar o produto:\n- " . $produto['nome'] . " (" . $precoFormatado . ")");
                $link_whatsapp = "https://api.whatsapp.com/send?phone={$numero_whatsapp}&text={$texto_whats}";
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-warning shadow-sm">
                        <img src="<?= $produto['imagem'] ?>" class="card-img-top p-2" alt="<?= $produto['nome'] ?>" style="height: 200px; object-fit: contain;">
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-dark fw-bold"><?= $produto['nome'] ?></h5>
                            
                            <p class="card-text text-muted small flex-grow-1"><?= $produto['descricao'] ?></p>
                            
                            <p class="card-text fs-4 text-success fw-bold mb-2"><?= $precoFormatado ?></p>
                            
                            <div class="mb-3">
                                <?php if (isset($produto['estoque']) && $produto['estoque'] > 0): ?>
                                    <span class="badge bg-success">Em Estoque (<?= $produto['estoque'] ?>)</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Esgotado</span>
                                <?php endif; ?>
                            </div>

                            <a href="<?= $link_whatsapp ?>" target="_blank" class="btn btn-success mt-auto fw-bold">
                                🟢 Comprar via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php 
include_once 'templete/footer.php';
?>