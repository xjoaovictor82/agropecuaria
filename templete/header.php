<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$itensNoTopo = isset($_SESSION['carrinho']) ? array_sum($_SESSION['carrinho']) : 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agropecuária Central</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="estilo.css">
</head>
<body class="bg-light">

<div class="flex-wrapper">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-warning border-3">
  <div class="container">
    <a class="navbar-brand text-warning fw-bold" href="index.php">AGRO<span class="text-danger">PECUÁRIA</span></a>
    
    <form class="d-flex mx-auto" action="produtos.php" method="GET" style="max-width: 400px; width: 100%;">
      <input class="form-control me-2" type="search" name="busca" placeholder="Buscar produto..." aria-label="Search">
      <button class="btn btn-outline-warning" type="submit">🔍</button>
    </form>

    <div class="navbar-nav d-flex flex-row align-items-center mt-2 mt-lg-0">
      <a class="nav-link active me-3" href="produtos.php">Produtos</a>
      
      <a class="btn btn-warning text-white fw-bold d-flex align-items-center" href="carrinho.php">
        🛒 <span class="badge bg-danger ms-2"><?= $itensNoTopo ?></span>
      </a>
    </div>
  </div>
</nav>