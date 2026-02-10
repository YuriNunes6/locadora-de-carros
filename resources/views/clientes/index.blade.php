<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; padding-top: 36px; background-color: #adadad }
        .box { max-width: 80%; margin: 0 auto; padding: 24px; border-radius: 10px; background-color: #9b9494; }
        input[type="text"] { width: 30%; padding: 10px; }
        input[type="email"] { width: 30%; padding: 10px; }
        input[type="password"] { width: 30%; padding: 10px; }
        button { padding: 8px 12px; cursor: pointer; }
        form { padding-left: 6px; }
        .row { display: flex; padding: 2px; gap: 10px; align-items: left; }
        .cliente { padding: 12px; border: 1px solid #858585; margin-top: 10px; border-radius: 8px; }
        .cliente form { margin: 0; }
        .btn-container { padding-top: 12px; display: flex; gap: 5px; margin-top: 10px;}
        .btn-acoes { padding: 10px; cursor: pointer; background-color:}
        .btn-criar { text-align: center; margin-top: 15px; }
        .btn-criar button{ width: 100%; padding: 10px; border-radius: 5px; background-color: #FF5C00; outline: none; border: none; cursor: pointer; }
        .title{ color:black; }
        .muted { color: #666; font-size: 12px; padding-top: 10px; padding-bottom: 10px; }
        h1 { text-align: center; }
        h2 { color: white; }
    </style>
</head>
<body>
<div class="box">
    <h1>Meus Clientes</h1>
    {{-- Listagem + Editar + Deletar na mesma tela --}}

    @forelse($clientes as $cliente)
        <div class="cliente">
            <form action="{{ route('clientes.update', $cliente) }}" method="POST">
                @csrf
                @method('PUT')
                <div><h2>{{ "{$cliente->nome}" }}</h2></div>
                <div class="row">
                    <input type="text" name="nome" disabled value="{{ $cliente->nome }}">
                    <input type="email" name="email" disabled value="{{ $cliente->email }}">
                    <input type="password" name="senha" disabled value="{{ $cliente->senha }}">
                    <input type="text" name="status" disabled value="{{ $cliente->status }}">
                </div>
            </form>

            <div class="btn-container">
                <form action="{{ route('clientes.edit', $cliente) }}" method="GET">
                    <button type="submit" class="btn-acoes">Editar</button>
                </form>

                <form action="{{ route('clientes.destroy', $cliente) }}" method="POST">
                @csrf
                @method('DELETE')
                    <button type="submit" class="btn-acoes" onclick="return confirm('Deseja excluir esse cliente?')">
                    Excluir
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p>Nenhum cliente cadastrado ainda.</p>
    @endforelse

    {{--Cadastrar Novo Cliente--}}
    <div class="btn-criar">
        <a href="{{ route('clientes.create') }}">
            <button type="button">Novo Cliente</button>
        </a>
    </div>

    {{--Meus Veículos--}}
    <div class="btn-criar">
        <a href="{{ route('carros.index') }}">
            <button type="button">Meus Veículos</button>
        </a>
    </div>

    <div class="btn-criar">
        <a href="{{ route('alugueis.index') }}">
            <button type="button">Aluguéis</button>
        </a>
    </div>
    
</div>
</body>
</html>