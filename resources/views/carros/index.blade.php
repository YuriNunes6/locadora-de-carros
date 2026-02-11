<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Carros</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #cfcfcf;
    }

    /* Navbar hover simples */
    .navbar .nav-link {
      transition: color 0.3s;
    }

    .navbar .nav-link:hover {
      color: #ffc107; /* cor dourada no hover */
    }

    /* Placa */
    .placa {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.35);
      margin-bottom: 20px;
      padding: 18px;
      position: relative;
      overflow: hidden;
    }

    /* faixa superior da placa */
    .placa::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 22%;
      background: #1c3297;
      opacity: 0.9;
    }

    .placa-header {
      position: relative;
      color: #fff;
      text-align: center;
      font-weight: 800;
      letter-spacing: 1px;
      padding: 4px 0;
      margin-bottom: 12px;
      font-size: 18px;
    }

    .placa-title {
      font-family: 'Arial Black', sans-serif;
      font-size: 26px;
      margin-top: 20px;
      margin-bottom: 5px;
      text-align: center;
      letter-spacing: 2px;
      color: #111;
    }

    .placa .placa-valor {
      font-family: 'Arial Black', sans-serif;
      font-size: 34px;
      letter-spacing: 4px;
      text-align: center;
      border: 3px solid #000;
      border-radius: 8px;
      padding: 10px 14px;
      background: #f7f7f7;
      width: 100%;
    }

    .placa .info {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      margin-top: 12px;
    }

    .placa .info .item {
      flex: 1;
      text-align: center;
      font-weight: 700;
      font-size: 14px;
      background: #f5f5f5;
      border: 1px solid #000;
      padding: 10px;
      border-radius: 8px;
    }

    .placa .btn {
      font-weight: 700;
    }
  </style>
</head>

<body class="bg-secondary bg-opacity-25">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">🚗 Locadora</a>

    <div class="navbar-nav ms-auto">
      <a class="nav-link text-white" href="{{ route('clientes.index') }}">Clientes</a>
      <a class="nav-link text-white" href="{{ route('carros.index') }}">Carros</a>
      <a class="nav-link text-white" href="{{ route('alugueis.index') }}">Aluguéis</a>
    </div>
  </div>
</nav>

<div class="container py-4">

  {{-- Listagem de carros --}}
  @forelse($carros as $carro)
    <div class="placa">

      <div class="placa-header">
        VEÍCULO REGISTRADO
      </div>

      <div class="placa-title">
        {{ $carro->marca }} - {{ $carro->modelo }}
      </div>

      <div class="placa-valor">
        {{ $carro->placa }}
      </div>

      <div class="info">
        <div class="item">Ano: {{ $carro->ano }}</div>
        <div class="item">Diária: R$ {{ $carro->preco_diaria }}</div>
        <div class="item">{{ ucfirst($carro->status) }}</div>
        <div class="item">Descrição: {{ ($carro->descricao) }}</div>
      </div>

      <div class="d-flex justify-content-center gap-2 mt-3">
        <form action="{{ route('carros.edit', $carro) }}" method="GET">
          <button class="btn btn-dark btn-sm">
            ✏️ Editar
          </button>
        </form>

        <form action="{{ route('carros.destroy', $carro) }}" method="POST">
          @csrf
          @method('DELETE')
          <button class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir esse carro?')">
            🗑️ Excluir
          </button>
        </form>
      </div>

    </div>
  @empty
    <div class="alert alert-info text-center">
      Nenhum veículo cadastrado ainda.
    </div>
  @endforelse

  <!-- Ações -->
  <div class="d-grid gap-2 mt-4">
    <a href="{{ route('carros.create') }}" class="btn btn-success">
      ➕ Novo Veículo
    </a>

    <a href="{{ route('clientes.index') }}" class="btn btn-outline-primary">
      👥 Meus Clientes
    </a>

    <a href="{{ route('alugueis.index') }}" class="btn btn-outline-dark">
      📄 Aluguéis
    </a>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
