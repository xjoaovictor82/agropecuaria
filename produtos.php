<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/conexao.php'; 
require_once 'config/funcoes.php';

try {
    $stmt = $pdo->query("SELECT * FROM produtos");
    $dadosDoBanco = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Erro ao buscar produtos no banco de dados: " . $e->getMessage());
}

foreach ($dadosDoBanco as $key => $produto) {
    if (!isset($produto['estoque'])) {
        foreach ($produto as $coluna => $valor) {
            if ($coluna != 'id' && $coluna != 'nome' && $coluna != 'preco' && is_numeric($valor)) {
                $dadosDoBanco[$key]['estoque'] = $valor;
            }
        }
    }
}

$produtosLimpos = validarEFiltrarProdutos($dadosDoBanco);
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$categoriaSelecionada = isset($_GET['cat']) ? $_GET['cat'] : 'racao_cachorro';

// NOVO: Captura o filtro de preço vindo da URL (Padrão: todos)
$precoFiltro = isset($_GET['preco']) ? $_GET['preco'] : 'todos';

$produtosFiltrados = [];
foreach ($produtosLimpos as $prod) {
    $catProduto = isset($prod['categoria']) ? strtolower($prod['categoria']) : 'racao_cachorro';
    $valorProduto = $prod['preco'];
    
    // 1. Primeiro filtra por Busca ou por Categoria
    $passouFiltroBase = false;
    if (!empty($busca)) {
        if (stripos($prod['nome'], $busca) !== false) {
            $passouFiltroBase = true;
        }
    } else {
        if ($catProduto === strtolower($categoriaSelecionada)) {
            $passouFiltroBase = true;
        }
    }

    // 2. Se passou no filtro base, agora aplica o filtro de Faixa de Preço
    if ($passouFiltroBase) {
        if ($precoFiltro == 'ate300' && $valorProduto <= 300) {
            $produtosFiltrados[] = $prod;
        } elseif ($precoFiltro == '300a450' && $valorProduto > 300 && $valorProduto <= 450) {
            $produtosFiltrados[] = $prod;
        } elseif ($precoFiltro == 'acima450' && $valorProduto > 450) {
            $produtosFiltrados[] = $prod;
        } elseif ($precoFiltro == 'todos') {
            $produtosFiltrados[] = $prod;
        }
    }
}

include_once 'templete/header.php';
$numero_whatsapp = "5544999029130"; 
?>

<div class="container my-5">
    
    <div class="mb-4 text-start">
        <a href="index.php" class="btn btn-outline-danger btn-sm fw-bold">← Voltar para o Início</a>
    </div>
    
    <h1 class="text-danger mb-4 fw-bold">
        <?= !empty($busca) ? "Resultados para: '" . htmlspecialchars($busca) . "'" : "Nossos Produtos" ?>
    </h1>

    <?php if (empty($busca)): ?>
    <ul class="nav nav-tabs mb-4 fw-bold">
        <li class="nav-item">
            <a class="nav-link text-dark <?= $categoriaSelecionada == 'racao_cachorro' ? 'active bg-warning text-white' : '' ?>" href="produtos.php?cat=racao_cachorro&preco=<?= $precoFiltro ?>">🐶 Rações Cachorro</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-dark <?= $categoriaSelecionada == 'racao_gato' ? 'active bg-warning text-white' : '' ?>" href="produtos.php?cat=racao_gato&preco=<?= $precoFiltro ?>">🐱 Rações Gatos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-dark <?= $categoriaSelecionada == 'racao_cavalo' ? 'active bg-warning text-white' : '' ?>" href="produtos.php?cat=racao_cavalo&preco=<?= $precoFiltro ?>">🐴 Rações Cavalo</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-dark <?= $categoriaSelecionada == 'aves' ? 'active bg-warning text-white' : '' ?>" href="produtos.php?cat=aves&preco=<?= $precoFiltro ?>">🦜 Aves</a>
        </li>
    </ul>

    <div class="mb-4 p-3 bg-white border rounded shadow-sm">
        <span class="fw-bold text-secondary me-3">Filtrar por Preço:</span>
        <div class="btn-group btn-group-sm" role="group">
            <a href="produtos.php?cat=<?= $categoriaSelecionada ?>&preco=todos" class="btn <?= $precoFiltro == 'todos' ? 'btn-danger' : 'btn-outline-danger' ?>">Todos os Preços</a>
            <a href="produtos.php?cat=<?= $categoriaSelecionada ?>&preco=ate300" class="btn <?= $precoFiltro == 'ate300' ? 'btn-danger' : 'btn-outline-danger' ?>">Até R$ 300</a>
            <a href="produtos.php?cat=<?= $categoriaSelecionada ?>&preco=300a450" class="btn <?= $precoFiltro == '300a450' ? 'btn-danger' : 'btn-outline-danger' ?>">R$ 300 - R$ 450</a>
            <a href="produtos.php?cat=<?= $categoriaSelecionada ?>&preco=acima450" class="btn <?= $precoFiltro == 'acima450' ? 'btn-danger' : 'btn-outline-danger' ?>">Acima de R$ 450</a>
        </div>
    </div>

    <?php else: ?>
        <div class="mb-4">
            <a href="produtos.php" class="btn btn-secondary btn-sm">Limpar Busca / Ver Categorias</a>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if (empty($produtosFiltrados)): ?>
            <div class="col-12 text-center my-5 text-muted">
                <h5>Nenhum produto encontrado nesta faixa de preço.</h5>
            </div>
        <?php else: ?>
            <?php foreach ($produtosFiltrados as $produto): 
                $precoFormatado = "R$ " . number_format($produto['preco'], 2, ',', '.');
                $idModal = "modalProduto" . $produto['id']; 
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-warning shadow-sm" data-bs-toggle="modal" data-bs-target="#<?= $idModal ?>" style="cursor: pointer;">
                        <img src="<?= $produto['imagem'] ?>" class="card-img-top p-2" alt="<?= $produto['nome'] ?>" style="height: 200px; object-fit: contain;">
                        <div class="card-body d-flex flex-column text-center">
                            <h5 class="card-title text-dark fw-bold mb-3"><?= $produto['nome'] ?></h5>
                            <p class="card-text fs-4 text-success fw-bold mb-2"><?= $precoFormatado ?></p>
                            <div class="mt-auto">
                                <?php if (isset($produto['estoque']) && $produto['estoque'] > 0): ?>
                                    <span class="badge bg-success">Em Estoque (<?= $produto['estoque'] ?>)</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Esgotado</span>
                                <?php endif; ?>
                                <small class="text-muted d-block mt-2">Clique para ver mais detalhes</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="<?= $idModal ?>" tabindex="-1" aria-labelledby="label<?= $idModal ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-warning">
                            <div class="modal-header bg-dark text-white">
                                <h5 class="modal-title fw-bold text-warning" id="label<?= $idModal ?>"><?= $produto['nome'] ?></h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="<?= $produto['imagem'] ?>" class="img-fluid mb-4 p-2" alt="<?= $produto['nome'] ?>" style="max-height: 250px; object-fit: contain;">
                                <h6 class="fw-bold text-secondary text-start">Descrição do Produto:</h6>
                                <p class="text-muted text-start mb-4" style="text-align: justify;"><?= $produto['descricao'] ?></p>
                                <h4 class="text-success fw-bold mb-3"><?= $precoFormatado ?></h4>
                                <div class="mb-3">
                                    <?php if (isset($produto['estoque']) && $produto['estoque'] > 0): ?>
                                        <span class="badge bg-success fs-6">Disponível em estoque (<?= $produto['estoque'] ?>)</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger fs-6">Esgotado temporariamente</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="modal-footer bg-light flex-column">
                                <a href="carrinho.php?acao=add&id=<?= $produto['id'] ?>" class="btn btn-warning text-white w-100 fw-bold mb-2">
                                    🛒 Adicionar ao Carrinho
                                </a>
                                <?php 
                                    $texto_whats = urlencode("Olá! Vi no site e gostaria de comprar o produto:\n- " . $produto['nome'] . " (" . $precoFormatado . ")");
                                    $link_whatsapp = "https://api.whatsapp.com/send?phone={$numero_whatsapp}&text={$texto_whats}";
                                ?>
                                <a href="<?= $link_whatsapp ?>" target="_blank" class="btn btn-success w-100 fw-bold">
                                    🟢 Comprar Avulso via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include_once 'templete/footer.php'; ?>