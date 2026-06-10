<?php 
// Carrega o topo do site (Menu)
include_once 'templete/header.php'; 
?>

<div class="bg-light py-5 border-bottom border-warning">
    <div class="container my-5 text-center">
        <h1 class="display-3 fw-bold text-dark">Agropecuária <span class="text-danger">Barbosa</span></h1>
        <p class="lead text-muted fs-4">Tudo para a sua lavoura, criação e campo em um só lugar com o melhor preço da região!</p>
        
        <div class="mt-4">
            <a href="produtos.php" class="btn btn-danger btn-lg px-5 py-3 border border-warning border-2 shadow-sm fw-bold">
                Conhecer Nossos Produtos
            </a>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="p-4 border rounded shadow-sm bg-white border-warning">
                <h3 class="text-danger fw-bold">🌾 Rações</h3>
                <p>Nutrição de alta qualidade para o seu rebanho e animais de estimação.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 border rounded shadow-sm bg-white border-warning">
                <h3 class="text-danger fw-bold">🌱 Sementes</h3>
                <p>As melhores sementes para garantir uma colheita forte e produtiva.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 border rounded shadow-sm bg-white border-warning">
                <h3 class="text-danger fw-bold">🛠️ Ferramentas</h3>
                <p>Equipamentos e ferramentas resistentes para facilitar o seu dia a dia.</p>
            </div>
        </div>
    </div>
</div>

<?php 
// Carrega o rodapé
include_once 'templete/footer.php'; 
?>