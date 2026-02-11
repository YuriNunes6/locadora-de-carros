{{-- resources/views/carros/edit.blade.php --}}
@extends('layouts.app') {{-- Herdando o layout base --}}

@section('title', "Editar Veículo: {$carro->marca} - {$carro->modelo}") {{-- Título da página --}}

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

            <h2 class="text-center mb-4">
                {{ "{$carro->marca} - {$carro->modelo}" }}
            </h2>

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
            <form action="{{ route('carros.update', $carro) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Linha 1 --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <input type="text"
                               name="marca"
                               class="form-control"
                               placeholder="Informe a marca do veículo..."
                               value="{{ old('marca', $carro->marca) }}">
                    </div>

                    <div class="col-md-4">
                        <input type="text"
                               name="modelo"
                               class="form-control"
                               placeholder="Informe o modelo do veículo..."
                               value="{{ old('modelo', $carro->modelo) }}">
                    </div>

                    <div class="col-md-4">
                        <input type="text"
                               name="placa"
                               class="form-control"
                               placeholder="Informe a placa do veículo..."
                               value="{{ old('placa', $carro->placa) }}">
                    </div>
                </div>

                {{-- Linha 2 --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <input type="text"
                               name="descricao"
                               class="form-control"
                               placeholder="Insira uma descrição (opcional)"
                               value="{{ old('descricao', $carro->descricao) }}">
                    </div>

                    <div class="col-md-3">
                        <input type="number"
                               name="ano"
                               class="form-control"
                               placeholder="Ano"
                               value="{{ old('ano', $carro->ano) }}">
                    </div>

                    <div class="col-md-3">
                        <input type="number"
                               name="preco_diaria"
                               step="0.01"
                               class="form-control"
                               placeholder="Diária (R$)"
                               value="{{ old('preco_diaria', $carro->preco_diaria) }}">
                    </div>
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <select name="status" class="form-select">
                        <option value="disponivel" {{ $carro->status == 'disponivel' ? 'selected' : '' }}>
                            Disponível
                        </option>
                        <option value="alugado" {{ $carro->status == 'alugado' ? 'selected' : '' }}>
                            Alugado
                        </option>
                        <option value="manutencao" {{ $carro->status == 'manutencao' ? 'selected' : '' }}>
                            Em manutenção
                        </option>
                    </select>
                </div>

                {{-- Botão --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">Confirmar</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
