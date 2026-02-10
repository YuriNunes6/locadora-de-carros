<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carros</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; padding-top: 36px; background-color: #adadad }
        .box { max-width: 80%; margin: 0 auto; padding: 24px; border-radius: 10px; background-color: #9b9494; }
        input[type="text"] { width: 30%; padding: 10px; }
        input[type="number"] { width: 30%; padding: 10px; }
        button { padding: 8px 12px; cursor: pointer; }
        form { padding-left: 6px; }
        .row { display: flex; padding: 2px; gap: 10px; align-items: left; }
        .row-2 { display: flex; padding: 2px; padding-top: 10px; gap: 10px; align-items: left; }
        .row-3 { display: flex; padding: 2px; padding-top: 10px; gap: 10px; align-items: center; }
        .carro { padding: 12px; border: 1px solid #858585; margin-top: 10px; border-radius: 8px; }
        .carro form { margin: 0; }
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
    <h1>Veículos Registrados</h1>
    {{-- Listagem + Editar + Deletar na mesma tela --}}

    @forelse($carros as $carro)
        <div class="carro">
            <form action="{{ route('carros.update', $carro) }}" method="POST">
                @csrf
                @method('PUT')
                <div><h2>{{ "{$carro->marca} - {$carro->modelo}" }}</h2></div>
                <div class="row">
                    <input type="text" name="marca" disabled value="{{ $carro->marca }}">
                    <input type="text" name="modelo" disabled value="{{ $carro->modelo }}">
                    <input type="text" name="placa" disabled value="{{ $carro->placa }}">
                </div>

                <div class="row-2">
                    <input type="number" name="ano" disabled value="{{ $carro->ano }}">
                    <input type="number" name="preco_diaria" step="0.01" disabled value="{{ $carro->preco_diaria }}">
                    <input type="text" name="descricao" disabled value="Descrição -  {{ $carro->descricao }}">
                </div>

                <div class="row-3">
                    <input type="text" name="status" disabled value="{{ ucfirst($carro->status) }}">
                </div>
            </form>

            <div class="btn-container">
                <form action="{{ route('carros.edit', $carro) }}" method="GET">
                    <button type="submit" class="btn-acoes">Editar</button>
                </form>

                <form action="{{ route('carros.destroy', $carro) }}" method="POST">
                @csrf
                @method('DELETE')
                    <button type="submit" class="btn-acoes" onclick="return confirm('Deseja excluir esse carro?')">
                    Excluir
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p>Nenhum veículo cadastrado ainda.</p>
    @endforelse

    {{--Cadastrar Novo Veículo--}}
    <div class="btn-criar">
        <a href="{{ route('carros.create') }}">
            <button type="button">Novo veículo</button>
        </a>
    </div>

    {{--Meus Clientes--}}
    <div class="btn-criar">
        <a href="{{ route('clientes.index') }}">
            <button type="button">Meus Clientes</button>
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