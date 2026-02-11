{{-- resources/views/alugueis/index.blade.php --}}
@extends('layouts.app') {{-- Herdando o layout base --}}

@section('title', 'Aluguéis') {{-- Título da página --}}

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

            <h1 class="text-center mb-4">Aluguéis</h1>

            {{-- Listagem de aluguéis --}}
            @forelse($alugueis as $aluguel)
                <div class="card mb-3">
                    <div class="card-body">

                        <h2 class="h5 text-dark mb-3">
                            {{ $aluguel->cliente->nome }} — {{ $aluguel->carro->modelo }}
                        </h2>

                        {{-- Informações principais --}}
                        <div class="row g-3 mb-2">
                            <div class="col-md-4">
                                <input type="text" class="form-control" disabled value="Cliente: {{ $aluguel->cliente->nome }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" disabled value="Carro: {{ $aluguel->carro->modelo }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" disabled value="Placa: {{ $aluguel->carro->placa }}">
                            </div>
                        </div>

                        {{-- Datas --}}
                        <div class="row g-3 mb-2">
                            <div class="col-md-4">
                                <input type="date" class="form-control" disabled value="{{ $aluguel->data_inicio }}">
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" disabled value="{{ $aluguel->data_final_prevista }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" disabled value="Entrega: {{ $aluguel->data_final_entregue ?? '—' }}">
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <input type="text" class="form-control" disabled value="Status: {{ ucfirst($aluguel->status) }}">
                            </div>
                        </div>

                        {{-- Ações --}}
                        <div class="d-flex gap-2">
                            @if($aluguel->status === 'aberto')
                                <a href="{{ route('alugueis.edit', $aluguel) }}" class="btn btn-primary">
                                    Editar
                                </a>
                            @endif

                            @if(in_array($aluguel->status, ['aberto', 'finalizado', 'cancelado']))
                                <form action="{{ route('alugueis.destroy', $aluguel) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Deseja remover este aluguel?')">
                                        Remover
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="alert alert-info text-center">
                    Nenhum aluguel registrado.
                </div>
            @endforelse

            {{-- Botões --}}
            <div class="row mt-4 g-3">
                <div class="col-md-4">
                    <a href="{{ route('alugueis.create') }}" class="btn btn-warning w-100">
                        Novo Aluguel
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('carros.index') }}" class="btn btn-secondary w-100">
                        Meus Veículos
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('clientes.index') }}" class="btn btn-success w-100">
                        Meus Clientes
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection