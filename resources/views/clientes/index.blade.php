{{-- resources/views/clientes/index.blade.php --}}
@extends('layouts.app') {{-- Herdando o layout base --}}

@section('title', 'Meus Clientes') {{-- Título da página --}}

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

            <h1 class="text-center mb-4">Meus Clientes</h1>

            {{-- Listagem de clientes --}}
            @forelse($clientes as $cliente)
                <div class="card mb-3">
                    <div class="card-body">

                        <h2 class="h5 text-dark mb-3">{{ $cliente->nome }}</h2>

                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" class="form-control" value="{{ $cliente->nome }}" disabled>
                            </div>

                            <div class="col-md-4">
                                <input type="email" class="form-control" value="{{ $cliente->email }}" disabled>
                            </div>

                            <div class="col-md-2">
                                <input type="password" class="form-control" value="{{ $cliente->senha }}" disabled>
                            </div>

                            <div class="col-md-3">
                                <input type="text" class="form-control" value="{{ $cliente->status }}" disabled>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-primary">
                                Editar
                            </a>

                            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Deseja excluir esse cliente?')">
                                    Excluir
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @empty
                <div class="alert alert-info text-center">
                    Nenhum cliente cadastrado ainda.
                </div>
            @endforelse

            {{-- Botões de navegação --}}
            <div class="row mt-4 g-3">
                <div class="col-md-4">
                    <a href="{{ route('clientes.create') }}" class="btn btn-warning w-100">Novo Cliente</a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('carros.index') }}" class="btn btn-secondary w-100">Meus Veículos</a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('alugueis.index') }}" class="btn btn-success w-100">Aluguéis</a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection