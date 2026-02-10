<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #82C0D9 }
        .box { max-width: 80%; margin: 0 auto; padding: 36px; border-radius: 10px; border: 1px solid #F5F5F5; background-color: white; }
        input[type="text"] { width: 30%; padding: 10px; }
        input[type="email"] { width: 30%; padding: 10px; }
        input[type="password"] { width: 30%; padding: 10px; }
        select{ width: 32.2%; padding: 10px; }
        button { padding: 8px 12px; cursor: pointer; }
        .row { display: flex; padding: 2px; gap: 10px; align-items: left; }
        .btn-container { padding-top: 12px; text-align: center; }
        .btn-acoes { padding: 8px; width: 100%; cursor: pointer; margin-top: 10px; }
        h2 { text-align: center; }
    </style>
</head>
<body>
<div class="box">
    <h2>Cadastrar Cliente</h2>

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

    {{-- Cadastrar Novo Cliente --}}
    <form action="{{ route('clientes.store') }}" method="POST" style="margin-top: 20px;">
        @csrf
        <div class="row">
                <input type="text" name="nome" placeholder="Informe o nome do cliente..." value="{{ old('nome') }}">
                <input type="email" name="email" placeholder="Informe o email do cliente..." value="{{ old('email') }}">
                <input type="password" name="senha" placeholder="Informe a senha do cliente..." value="{{ old('senha') }}">
                <select name="status">
                    <option value="ativo">Ativo</option>
                    <option value="inativo">Inativo</option>
                </select>
        </div>

        <div class="btn-container">
            <button class="btn-acoes" type="submit">Confirmar</button>
            <a href="{{ route('clientes.index') }}">
                <button type="button" class="btn-acoes">Meus Clientes</button>
            </a>
        </div>
    </form>