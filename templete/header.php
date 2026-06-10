<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agropecuária Central</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-agro-amarelo { background-color: #ffc107; }
        .text-agro-vermelho { color: #dc3545; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-warning border-3">
  <div class="container">
    <a class="navbar-brand text-warning fw-bold" href="index.php">AGRO<span class="text-danger">PECUÁRIA</span></a>
    
    <form class="d-flex mx-auto" action="produtos.php" method="GET" style="max-width: 400px; width: 100%;">
      <input class="form-control me-2" type="search" name="busca" placeholder="Buscar produto..." aria-label="Search">
      <button class="btn btn-outline-warning" type="submit">🔍</button>
    </form>

    <div class="navbar-nav">
      <a class="nav-link active" href="produtos.php">Produtos</a>
    </div>
  </div>
</nav>