<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #82C0D9 }
        .box { max-width: 80%; margin: 0 auto; padding: 24px; border-radius: 10px; border: 1px solid #F5F5F5; background-color: white; }
        input[type="text"] { width: 30%; padding: 10px; }
        input[type="email"] { width: 30%; padding: 10px; }
        input[type="password"] { width: 30%; padding: 10px; }
        select{ width: 32.2%; padding: 10px; }
        button { padding: 8px 12px; cursor: pointer; }
        form { padding-left: 2px; }
        .row { display: flex; gap: 10px; align-items: center; }
        .cliente { padding: 12px; border: 1px solid #ddd; margin-top: 10px; border-radius: 8px; }
        .cliente form { margin: 0; }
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
    <h2>{{ "{$cliente->nome}" }}</h2>

        {{--Editar cliente--}}
        <div class="cliente">
            <form action="{{ route('clientes.update', $cliente) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <input type="text" name="nome" placeholder="Informe o nome do cliente..." value="{{ old('nome', $cliente->nome) }}">
                    <input type="email" name="email" placeholder="Informe o email do cliente..." value="{{ old('email', $cliente->email) }}">
                    <input type="password" name="senha" placeholder="Informe a senha do cliente..." value="{{ old('senha', $cliente->senha) }}">
                    <select name="status">
                        <option value="ativo">Ativo</option>
                        <option value="inativo">Inativo</option>
                    </select>
                </div>

                <div class="btn-container">
                    <button class="btn-acoes" type="submit">Confirmar</button>
                </div>         
        </div>
</div>

</body>
</html>