{{-- resources/views/clientes/edit.blade.php --}}
@extends('layouts.app') {{-- Herdando o layout base --}}

@section('title', "Editar Cliente: {$cliente->nome}") {{-- Título da página --}}

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

            <h2 class="text-center mb-4">{{ $cliente->nome }}</h2>

            {{-- Erros --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Ops!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulário de edição --}}
            <form action="{{ route('clientes.update', $cliente) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <input type="text"
                               name="nome"
                               class="form-control"
                               placeholder="Informe o nome do cliente..."
                               value="{{ old('nome', $cliente->nome) }}">
                    </div>

                    <div class="col-md-3">
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Informe o email do cliente..."
                               value="{{ old('email', $cliente->email) }}">
                    </div>

                    <div class="col-md-3">
                        <input type="password"
                               name="senha"
                               class="form-control"
                               placeholder="Informe a senha do cliente..."
                               value="{{ old('senha', $cliente->senha) }}">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="ativo" {{ $cliente->status == 'ativo' ? 'selected' : '' }}>Ativo</option>
                            <option value="inativo" {{ $cliente->status == 'inativo' ? 'selected' : '' }}>Inativo</option>
                        </select>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">Confirmar</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
