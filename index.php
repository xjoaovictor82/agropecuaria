<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/conexao.php';
require_once 'config/funcoes.php';

// Puxar apenas 3 produtos aleatórios ou os primeiros do banco para os "Destaques"
try {
    $stmt = $pdo->query("SELECT * FROM produtos LIMIT 3");
    $dadosDoBanco = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $produtosDestaque = validarEFiltrarProdutos($dadosDoBanco);
} catch (Exception $e) {
    $produtosDestaque = []; // Caso falhe, exibe a página sem os cards
}

include_once 'templete/header.php';
?>

<div class="bg-dark text-white py-5 mb-5 border-bottom border-warning border-3" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1583337130417-3346a1be7dee?q=80&w=1200') no-repeat center center; background-size: cover;">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold text-warning mb-2">AGROPECUÁRIA BARBOSA</h1>
        <p class="lead text-light mb-4">Tudo o que seu animal precisa, com a qualidade e o carinho que ele merece.</p>
        <a href="produtos.php" class="btn btn-danger btn-lg fw-bold px-4 shadow">🛒 Ver Nosso Catálogo Completo</a>
    </div>
</div>

<div class="container mb-5">
    <div class="row text-center g-4">
        <div class="col-md-4">
            <div class="p-3 bg-white border border-warning rounded shadow-sm h-100">
                <div class="fs-1 mb-2">🌾</div>
                <h5 class="fw-bold text-dark">Melhores Marcas</h5>
                <p class="text-muted small mb-0">Trabalhamos apenas com rações premium e selecionadas para o campo e cidade.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 bg-white border border-warning rounded shadow-sm h-100">
                <div class="fs-1 mb-2">💬</div>
                <h5 class="fw-bold text-dark">Atendimento Rápido</h5>
                <p class="text-muted small mb-0">Monte seu carrinho e finalize seu pedido diretamente pelo nosso WhatsApp.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 bg-white border border-warning rounded shadow-sm h-100">
                <div class="fs-1 mb-2">🐴</div>
                <h5 class="fw-bold text-dark">Tradição e Confiança</h5>
                <p class="text-muted small mb-0">Atendendo com dedicação, oferecendo o melhor suporte para a sua criação.</p>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <h2 class="text-center text-danger fw-bold mb-4">⭐ Destaques da Semana</h2>
    
    <div class="row justify-content-center">
        <?php if (empty($produtosDestaque)): ?>
            <div class="col-12 text-center text-muted">
                <p>Nenhum produto em destaque no momento.</p>
            </div>
        <?php else: ?>
            <?php foreach ($produtosDestaque as $produto): 
                $precoFormatado = "R$ " . number_format($produto['preco'], 2, ',', '.');
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-warning shadow-sm">
                        <img src="<?= $produto['imagem'] ?>" class="card-img-top p-3" alt="<?= $produto['nome'] ?>" style="height: 180px; object-fit: contain;">
                        
                        <div class="card-body d-flex flex-column text-center">
                            <h5 class="card-title text-dark fw-bold mb-2"><?= $produto['nome'] ?></h5>
                            <p class="card-text text-success fw-bold fs-5 mb-3"><?= $precoFormatado ?></p>
                            
                            <a href="produtos.php?busca=<?= urlencode($produto['nome']) ?>" class="btn btn-outline-warning btn-sm mt-auto fw-bold">
                                Ver Detalhes e Comprar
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