<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carros</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #82C0D9 }
        .box { max-width: 80%; margin: 0 auto; padding: 24px; border-radius: 10px; border: 1px solid #F5F5F5; background-color: white; }
        input[type="text"] { width: 30%; padding: 10px; }
        input[type="number"] { width: 30%; padding: 10px; }
        select{ width: 32.2%; padding: 10px; }
        button { padding: 8px 12px; cursor: pointer; }
        form { padding-left: 2px; }
        .row { display: flex; gap: 10px; align-items: center; }
        .row-2 { display: flex; padding: 2px; padding-top: 10px; gap: 10px; align-items: center; }
        .row-3 { display: flex; padding: 2px; padding-top: 10px; gap: 10px; align-items: center; }
        .carro { padding: 12px; border: 1px solid #ddd; margin-top: 10px; border-radius: 8px; }
        .carro form { margin: 0; }
        .btn-container { padding-top: 12px; display: flex; gap: 5px; margin-top: 10px;}
        .btn-acoes { padding: 10px; cursor: pointer; }
        .btn-criar { text-align: center; margin-top: 15px; }
        .btn-criar button{ width: 100%; padding: 10px; cursor: pointer; }
        .muted { color: #666; font-size: 12px; padding-top: 10px; padding-bottom: 10px; }
        h2 { text-align: center; }
    </style>
</head>

<body>

<div class="box">
    <h2>{{ "{$carro->marca} - {$carro->modelo}" }}</h2>

        {{--Editar Carro--}}
        <div class="carro">
            <form action="{{ route('carros.update', $carro) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <input type="text" name="marca" placeholder="Informe a marca do veículo..." value="{{ old('marca', $carro->marca) }}">
                    <input type="text" name="modelo" placeholder="Informe o modelo do veículo..." value="{{ old('modelo', $carro->modelo) }}">
                    <input type="text" name="placa" placeholder="Informe a placa do veículo..." value="{{ old('placa', $carro->placa) }}">
                </div>

                <div class="row-2">
                    <input type="text" name="descricao" placeholder="Insira uma descrição (opcional)" value="{{ old('descricao', $carro->descricao) }}">
                    <input type="number" name="ano" placeholder="Informe o ano do veículo..." value="{{ old('ano', $carro->ano) }}">
                    <input type="number" name="preco_diaria" step="0.01" placeholder="Informe a diária do veículo..." value="{{ old('preco_diaria', $carro->preco_diaria) }}">
                </div>

                <div class="row-3"> 
                    <select name="status">
                        <option value="disponivel" {{ $carro->status == 'disponivel' ? 'selected' : '' }}>Disponível</option>
                        <option value="alugado" {{ $carro->status == 'alugado' ? 'selected' : '' }}>Alugado</option>
                        <option value="manutencao" {{ $carro->status == 'manutencao' ? 'selected' : '' }}>Em manutenção</option>
                    </select>
                </div>

                <div class="btn-container">
                    <button class="btn-acoes" type="submit">Confirmar</button>
                </div>         
        </div>
</div>

</body>
</html>