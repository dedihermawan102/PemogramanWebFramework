<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produk LIDI SAWIT</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .hero {
      background: #f8f9fa;
      padding: 60px 20px;
      text-align: center;
    }
    .hero img {
      max-width: 100%;
      border-radius: 12px;
      margin-top: 20px;
    }
    footer {
      background: #212529;
      color: #fff;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">Produk LIDI SAWIT</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/produk">Product</a></li>
        <li class="nav-item"><a class="nav-link" href="/about">About Me</a></li>
        <li class="nav-item"><a class="nav-link" href="/kontak">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
  @yield('content')
</div>

<footer>
  <p>&copy; 2025 Lidi Sawit. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
