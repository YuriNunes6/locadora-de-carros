{{-- resources/views/clientes/create.blade.php --}}
@extends('layouts.app') {{-- Herdando o layout base --}}

@section('title', 'Cadastrar Cliente') {{-- Título da página --}}

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

            <h2 class="text-center mb-4">Cadastrar Cliente</h2>

            {{-- Exibir erros de validação --}}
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

            {{-- Formulário de cadastro --}}
            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <input type="text"
                               name="nome"
                               class="form-control"
                               placeholder="Informe o nome do cliente..."
                               value="{{ old('nome') }}">
                    </div>

                    <div class="col-md-3">
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Informe o email do cliente..."
                               value="{{ old('email') }}">
                    </div>

                    <div class="col-md-3">
                        <input type="password"
                               name="senha"
                               class="form-control"
                               placeholder="Informe a senha do cliente..."
                               value="{{ old('senha') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="ativo">Ativo</option>
                            <option value="inativo">Inativo</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100">
                        Confirmar
                    </button>

                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary w-100">
                        Meus Clientes
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection