{{-- resources/views/alugueis/edit.blade.php --}}
@extends('layouts.app') {{-- Herdando o layout base --}}

@section('title', 'Editar Aluguel') {{-- Título da página --}}

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

            <h2 class="text-center mb-4">
                {{ $aluguel->cliente->nome }} — {{ $aluguel->carro->modelo }}
            </h2>

            {{-- Editar Aluguel --}}
            <form action="{{ route('alugueis.update', $aluguel) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Cliente e Carro (não editáveis) --}}
                <div class="row g-3 mb-3 align-items-center">
                    <div class="col-md-4">
                        <input type="text" class="form-control" disabled value="Cliente: {{ $aluguel->cliente->nome }}">
                        <input type="hidden" name="cliente_id" value="{{ $aluguel->cliente_id }}">
                    </div>

                    <div class="col-md-4">
                        <input type="text" class="form-control" disabled value="Carro: {{ $aluguel->carro->modelo }}">
                        <input type="hidden" name="carro_id" value="{{ $aluguel->carro_id }}">
                    </div>

                    <div class="col-md-4">
                        <select name="status" class="form-select" required>
                            <option value="aberto" {{ $aluguel->status === 'aberto' ? 'selected' : '' }}>Aberto</option>
                            <option value="finalizado" {{ $aluguel->status === 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                            <option value="cancelado" {{ $aluguel->status === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                </div>

                {{-- Datas --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <input type="date" name="data_inicio" class="form-control"
                               value="{{ old('data_inicio', $aluguel->data_inicio) }}">
                    </div>

                    <div class="col-md-4">
                        <input type="date" name="data_final_prevista" class="form-control"
                               value="{{ old('data_final_prevista', $aluguel->data_final_prevista) }}">
                    </div>

                    <div class="col-md-4">
                        <input type="date" name="data_final_entregue" class="form-control"
                               value="{{ old('data_final_entregue', $aluguel->data_final_entregue) }}">
                    </div>
                </div>

                {{-- Botões --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100">
                        Confirmar
                    </button>

                    <a href="{{ route('alugueis.index') }}" class="btn btn-secondary w-100">
                        Voltar
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
