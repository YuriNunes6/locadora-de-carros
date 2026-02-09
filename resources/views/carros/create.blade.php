<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carro</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #82C0D9 }
        .box { max-width: 80%; margin: 0 auto; padding: 36px; border-radius: 10px; border: 1px solid #F5F5F5; background-color: white; }
        input[type="text"] { width: 30%; padding: 10px; }
        input[type="number"] { width: 30%; padding: 10px; }
        select{ width: 32.2%; padding: 10px; }
        button { padding: 8px 12px; cursor: pointer; }
        .row { display: flex; padding: 2px; gap: 10px; align-items: left; }
        .row-2 { display: flex; padding: 2px; padding-top: 10px; gap: 10px; align-items: left; }
        .row-3 { display: flex; padding: 2px; padding-top: 10px; gap: 10px; align-items: center; }
        .btn-container { padding-top: 12px; text-align: center; }
        .btn-acoes { padding: 8px; width: 100%; cursor: pointer; margin-top: 10px; }
        h2 { text-align: center; }
    </style>
</head>
<body>
<div class="box">
    <h2>Cadastrar Veículo</h2>

    {{-- Erros --}}
    @if ($errors->any())
        <div style="background:#ffe5e5;padding:12px;border-radius:8px;">
            <b>Ops:</b>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Cadastrar Novo Veículo --}}
    <form action="{{ route('carros.store') }}" method="POST" style="margin-top: 20px;">
        @csrf
        <div class="row">
                <input type="text" name="marca" placeholder="Informe a marca do veículo..." value="{{ old('marca') }}">
                <input type="text" name="modelo" placeholder="Informe o modelo do veículo..." value="{{ old('modelo') }}">
                <input type="text" name="placa" placeholder="Informe a placa do veículo..." value="{{ old('placa') }}">
        </div>

        <div class="row-2">
            <input type="text" name="descricao" placeholder="Insira uma descrição (opcional)" value="{{ old('descricao') }}">
            <input type="number" name="ano" placeholder="Informe o ano do veículo..." value="{{ old('ano') }}">
            <input type="number" name="preco_diaria" step="0.01" placeholder="Informe a diária do veículo..." value="{{ old('preco_diaria') }}">
        </div>

        <div class="row-3"> 
            <select name="status">
                    <option value="disponivel">Disponível</option>
                    <option value="alugado">Alugado</option>
                    <option value="manutencao">Em manutenção</option>
            </select>
        </div>

        <div class="btn-container">
            <button class="btn-acoes" type="submit">Confirmar</button>
            <a href="{{ route('carros.index') }}">
                <button type="button" class="btn-acoes">Meus Clientes</button>
            </a>
        </div>
    </form>