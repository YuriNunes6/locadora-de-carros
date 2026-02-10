<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastrar Aluguel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #82C0D9 }
        .box { max-width: 80%; margin: 0 auto; padding: 36px; border-radius: 10px; border: 1px solid #F5F5F5; background-color: white; }
        input[type="date"] { width: 30%; padding: 10px; }
        select { width: 32.2%; padding: 10px; }
        button { padding: 8px 12px; cursor: pointer; }
        .row { display: flex; gap: 10px; padding: 2px; }
        .row-2 { display: flex; gap: 10px; padding-top: 10px; }
        .inputs { display: flex; flex-direction: column; flex: 1; min-width: 180px; }
        .inputs input[type="date"] { width: 91%; padding: 10px; }
        .inputs label { margin-top: 5px; margin-bottom: 3px; }
        .btn-container { padding-top: 12px; text-align: center; }
        .btn-acoes { padding: 8px; width: 100%; cursor: pointer; margin-top: 10px; }
        h2 { text-align: center; }
        .erro { background:#ffe5e5; padding:12px; border-radius:8px; margin-bottom:10px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Cadastrar Aluguel</h2>

    {{-- Erros --}}
    @if ($errors->any())
        <div class="erro">
            <b>Ops:</b>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Cadastrar Novo Aluguel --}}
    <form action="{{ route('alugueis.store') }}" method="POST" style="margin-top: 20px;">
        @csrf
        <input type="hidden" name="status" value="aberto">

        <div class="row">
            {{-- Cliente --}}
            <select required name="cliente_id">
                <option value="" disabled selected>Selecione o cliente</option>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nome }}
                    </option>
                @endforeach
            </select>

            {{-- Carro --}}
            <select required name="carro_id">
                <option value="" disabled selected>Selecione o veículo disponível</option>
                @forelse($carros as $carro)
                    <option value="{{ $carro->id }}" {{ old('carro_id') == $carro->id ? 'selected' : '' }}>
                        {{ $carro->modelo }} — Placa: {{ $carro->placa }}
                    </option>
                @empty
                    <option disabled>Nenhum carro disponível</option>
                @endforelse
            </select>
        </div>

        <div class="row-2">
            {{-- Data início --}}
            <div class="inputs">
                <label for="data_inicio">Data do aluguel</label>
                <input type="date" name="data_inicio" id="data_inicio" value="{{ old('data_inicio') }}" required>
            </div>

            {{-- Data prevista --}}
            <div class="inputs">
                <label for="data_final_prevista">Data de devolução prevista</label>
                <input type="date" name="data_final_prevista" id="data_final_prevista" value="{{ old('data_final_prevista') }}" required>
            </div>
            
        </div>

        <div class="btn-container">
            <button class="btn-acoes" type="submit">Confirmar</button>

            <a href="{{ route('alugueis.index') }}">
                <button type="button" class="btn-acoes">Voltar</button>
            </a>
        </div>
    </form>
</div>

</body>
</html>