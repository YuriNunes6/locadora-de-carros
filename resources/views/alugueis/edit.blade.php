<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Aluguel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #82C0D9 }
        .box { max-width: 80%; margin: 0 auto; padding: 24px; border-radius: 10px; border: 1px solid #F5F5F5; background-color: white; }
        input[type="text"], input[type="date"] { width: 30%; padding: 10px; }
        select { width: 32.2%; padding: 10px; }
        button { padding: 8px 12px; cursor: pointer; }
        form { padding-left: 2px; }
        .row { display: flex; gap: 10px; align-items: center; }
        .row-2 { display: flex; padding-top: 10px; gap: 10px; align-items: center; }
        .aluguel { padding: 12px; border: 1px solid #ddd; margin-top: 10px; border-radius: 8px; }
        .btn-container { padding-top: 12px; display: flex; gap: 5px; margin-top: 10px; }
        .btn-acoes { padding: 10px; cursor: pointer; }
        h2 { text-align: center; }
    </style>
</head>

<body>

<div class="box">
    <h2>
        {{ $aluguel->cliente->nome }} —
        {{ $aluguel->carro->modelo }}
    </h2>

    {{-- Editar Aluguel --}}
    <div class="aluguel">
        <form action="{{ route('alugueis.update', $aluguel) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Cliente e Carro (não editáveis) --}}
            <div class="row">
                <input type="text" disabled value="Cliente: {{ $aluguel->cliente->nome }}">
                <input type="hidden" name="cliente_id" value="{{ $aluguel->cliente_id }}">

                <input type="text" disabled value="Carro: {{ $aluguel->carro->modelo }}">
                <input type="hidden" name="carro_id" value="{{ $aluguel->carro_id }}">

                <select name="status" id="status" required>
                    <option value="aberto" {{ $aluguel->status === 'aberto' ? 'selected' : '' }}>Aberto</option>
                    <option value="finalizado" {{ $aluguel->status === 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                    <option value="cancelado" {{ $aluguel->status === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>

            {{-- Datas --}}
            <div class="row-2">
                <input type="date"
                    name="data_inicio"
                    value="{{ old('data_inicio', $aluguel->data_inicio) }}">

                <input type="date"
                    name="data_final_prevista"
                    value="{{ old('data_final_prevista', $aluguel->data_final_prevista) }}">

                 <input type="date"
                    name="data_final_entregue"
                    value="{{ old('data_final_entregue', $aluguel->data_final_entregue) }}">
            </div>

            {{-- Ações --}}
            <div class="btn-container">
                <button class="btn-acoes" type="submit">Confirmar</button>
            </div>         
        </form>
    </div>
</div>

</body>
</html>