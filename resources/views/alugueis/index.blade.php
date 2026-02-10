<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aluguéis</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            padding-top: 36px;
            background-color: #adadad;
        }

        .box {
            max-width: 80%;
            margin: 0 auto;
            padding: 24px;
            border-radius: 10px;
            background-color: #9b9494;
        }

        input[type="text"], input[type="date"] {
            width: 30%;
            padding: 10px;
        }

        button {
            padding: 8px 12px;
            cursor: pointer;
        }

        .row {
            display: flex;
            gap: 10px;
            padding: 4px 0;
        }

        .row-2 {
            display: flex;
            gap: 10px;
            padding-top: 8px;
        }

        .aluguel {
            padding: 12px;
            border: 1px solid #858585;
            margin-top: 12px;
            border-radius: 8px;
            background-color: #8f8f8f;
        }

        .btn-container {
            padding-top: 12px;
            display: flex;
            gap: 8px;
        }

        .btn-acoes {
            padding: 10px;
            cursor: pointer;
        }

        .btn-criar {
            text-align: center;
            margin-top: 20px;
        }

        .btn-criar button {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            background-color: #FF5C00;
            border: none;
            cursor: pointer;
        }

        h1 {
            text-align: center;
        }

        h2 {
            color: white;
            margin-bottom: 6px;
        }
    </style>
</head>

<body>

<div class="box">
    <h1>Aluguéis Registrados</h1>

    {{-- Listagem --}}
    @forelse($alugueis as $aluguel)
        <div class="aluguel">

            <h2>
                {{ $aluguel->cliente->nome }} —
                {{ $aluguel->carro->modelo }}
            </h2>

            {{-- Informações principais --}}
            <div class="row">
                <input type="text" disabled value="Cliente: {{ $aluguel->cliente->nome }}">
                <input type="text" disabled value="Carro: {{ $aluguel->carro->modelo }}">
                <input type="text" disabled
                value="Placa: {{ $aluguel->carro->placa }}">
            </div>

            {{-- Datas --}}
            <div class="row-2">
                <input type="date" disabled value="{{ $aluguel->data_inicio }}">
                <input type="date" disabled value="{{ $aluguel->data_final_prevista }}">
                <input type="text" disabled
                       value="Entrega: {{ $aluguel->data_final_entregue ?? '—' }}">
            </div>

            {{-- Status --}}
            <div class="row-2">
                <input type="text" name="status" disabled value="Status: {{ ucfirst($aluguel->status) }}">
            </div>

            {{-- Ações --}}
            <div class="btn-container">

                {{-- Editar apenas se estiver aberto --}}
                @if($aluguel->status === 'aberto')
                    <form action="{{ route('alugueis.edit', $aluguel) }}" method="GET">
                        <button type="submit" class="btn-acoes">
                            Editar
                        </button>
                    </form>
                @endif

                {{-- Cancelar apenas se estiver aberto --}}
                @if($aluguel->status === 'aberto' || $aluguel->status === 'finalizado' || $aluguel->status === 'cancelado' )
                    <form action="{{ route('alugueis.destroy', $aluguel) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn-acoes"
                                onclick="return confirm('Deseja remover este aluguel?')">
                            Remover
                        </button>
                    </form>
                @endif

            </div>
        </div>
    @empty
        <p style="text-align: center;">Nenhum aluguel registrado.</p>
    @endforelse

    {{-- Criar novo aluguel --}}
    <div class="btn-criar">
        <a href="{{ route('alugueis.create') }}">
            <button type="button">Novo Aluguel</button>
        </a>
    </div>

    {{-- Voltar para carros --}}
    <div class="btn-criar">
        <a href="{{ route('carros.index') }}">
            <button type="button">Meus Veículos</button>
        </a>
    </div>

    <div class="btn-criar">
        <a href="{{ route('carros.index') }}">
            <button type="button">Meus Clientes</button>
        </a>
    </div>

</div>

</body>
</html>
