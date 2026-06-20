<?php
// Inicia a sessão para podermos usar a "sacola" de compras
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/conexao.php';
require_once 'config/funcoes.php';

// 1. LÓGICA PARA ADICIONAR ITEM AO CARRINHO
if (isset($_GET['acao']) && $_GET['acao'] == 'add') {
    $id = (int)$_GET['id'];
    
    // Se o produto ainda não está no carrinho, adiciona com quantidade 1
    if (!isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id] = 1;
    } else {
        // Se já está, apenas aumenta a quantidade
        $_SESSION['carrinho'][$id]++;
    }
    // Redireciona de volta para a página de produtos para não duplicar ao dar F5
    header('Location: produtos.php');
    exit;
}

// 2. LÓGICA PARA REMOVER ITEM DO CARRINHO
if (isset($_GET['acao']) && $_GET['acao'] == 'remove') {
    $id = (int)$_GET['id'];
    if (isset($_SESSION['carrinho'][$id])) {
        unset($_SESSION['carrinho'][$id]);
    }
    header('Location: carrinho.php');
    exit;
}

// 3. LÓGICA PARA LIMPAR TODO O CARRINHO
if (isset($_GET['acao']) && $_GET['acao'] == 'limpar') {
    unset($_SESSION['carrinho']);
    header('Location: carrinho.php');
    exit;
}

include_once 'templete/header.php';

// Buscar todos os produtos do banco para cruzar os dados com o carrinho
try {
    $stmt = $pdo->query("SELECT * FROM produtos");
    $dadosDoBanco = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $produtosLimpos = validarEFiltrarProdutos($dadosDoBanco);
} catch (Exception $e) {
    die("Erro: " . $e->getMessage());
}

// Organiza os produtos mapeados pelo ID para facilitar a busca
$produtosPorId = [];
foreach ($produtosLimpos as $p) {
    $produtosPorId[$p['id']] = $p;
}

$totalGeral = 0;
$itensNoCarrinho = isset($_SESSION['carrinho']) ? $_SESSION['carrinho'] : [];
?>

<div class="container my-5">
    <div class="mb-4">
        <a href="produtos.php" class="btn btn-outline-danger btn-sm fw-bold">← Continuar Comprando</a>
    </div>

    <h1 class="text-danger mb-4 fw-bold">🛒 Seu Carrinho de Compras</h1>

    <?php if (empty($itensNoCarrinho)): ?>
        <div class="alert alert-warning text-center py-5">
            <h4 class="fw-bold">Seu carrinho está vazio!</h4>
            <p class="text-muted mb-4">Navegue pelos nossos produtos e monte seu pedido.</p>
            <a href="produtos.php" class="btn btn-warning fw-bold text-white">Ver Produtos</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-warning">
                    <div class="table-responsive">
                        <table class="table table-align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço</th>
                                    <th class="text-center">Qtd</th>
                                    <th>Subtotal</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $textoWhatsAppFinal = "Olá! Gostaria de fazer o seguinte pedido:\n\n";
                                
                                foreach ($itensNoCarrinho as $id => $qtd): 
                                    // Verifica se o produto existe no banco
                                    if (!isset($produtosPorId[$id])) continue;
                                    
                                    $prod = $produtosPorId[$id];
                                    $subtotal = $prod['preco'] * $qtd;
                                    $totalGeral += $subtotal;
                                    
                                    // Monta a linha de texto para o WhatsApp
                                    $textoWhatsAppFinal .= "- {$prod['nome']} (Qtd: {$qtd}) - R$ " . number_format($subtotal, 2, ',', '.') . "\n";
                                ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?= $prod['imagem'] ?>" alt="<?= $prod['nome'] ?>" style="width: 50px; height: 50px; object-fit: contain;" class="me-3">
                                                <span class="fw-bold text-dark"><?= $prod['nome'] ?></span>
                                            </div>
                                        </td>
                                        <td>R$ <?= number_format($prod['preco'], 2, ',', '.') ?></td>
                                        <td class="text-center fw-bold"><?= $qtd ?></td>
                                        <td class="text-success fw-bold">R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
                                        <td class="text-center">
                                            <a href="carrinho.php?acao=remove&id=<?= $id ?>" class="btn btn-sm btn-outline-danger">❌ Remover</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-3 text-start">
                    <a href="carrinho.php?acao=limpar" class="btn btn-sm btn-secondary fw-bold">Esvaziar Carrinho</a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-warning shadow-sm p-4 bg-light">
                    <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">Resumo do Pedido</h4>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fs-5 fw-bold text-secondary">Total Geral:</span>
                        <span class="fs-3 fw-bold text-success">R$ <?= number_format($totalGeral, 2, ',', '.') ?></span>
                    </div>

                    <?php
                    // Finaliza o texto do Whats com o total do carrinho
                    $textoWhatsAppFinal .= "\n*Total Geral: R$ " . number_format($totalGeral, 2, ',', '.') . "*";
                    $numero_whatsapp = "5544999029130"; 
                    $link_whatsapp_final = "https://api.whatsapp.com/send?phone={$numero_whatsapp}&text=" . urlencode($textoWhatsAppFinal);
                    ?>

                    <a href="<?= $link_whatsapp_final ?>" target="_blank" class="btn btn-success btn-lg w-100 fw-bold shadow">
                        🟢 Finalizar Pedido via WhatsApp
                    </a>
                    <small class="text-muted d-block text-center mt-2">Isso enviará a lista completa dos itens para a Agropecuária.</small>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include_once 'templete/footer.php'; ?>