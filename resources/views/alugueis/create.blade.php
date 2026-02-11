{{-- resources/views/alugueis/create.blade.php --}}
@extends('layouts.app') {{-- Herdando o layout base --}}

@section('title', 'Cadastrar Aluguel') {{-- Título da página --}}

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

            <h2 class="text-center mb-4">Cadastrar Aluguel</h2>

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

            {{-- Cadastrar Novo Aluguel --}}
            <form action="{{ route('alugueis.store') }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="aberto">

                <div class="row g-3 mb-3">
                    {{-- Cliente --}}
                    <div class="col-md-6">
                        <select required name="cliente_id" class="form-select">
                            <option value="" disabled selected>Selecione o cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}"
                                    {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Carro --}}
                    <div class="col-md-6">
                        <select required name="carro_id" class="form-select">
                            <option value="" disabled selected>Selecione o veículo disponível</option>
                            @forelse($carros as $carro)
                                <option value="{{ $carro->id }}"
                                    {{ old('carro_id') == $carro->id ? 'selected' : '' }}>
                                    {{ $carro->modelo }} — Placa: {{ $carro->placa }}
                                </option>
                            @empty
                                <option disabled>Nenhum carro disponível</option>
                            @endforelse
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    {{-- Data início --}}
                    <div class="col-md-6">
                        <label for="data_inicio" class="form-label">Data do aluguel</label>
                        <input type="date" name="data_inicio" id="data_inicio"
                               class="form-control"
                               value="{{ old('data_inicio') }}" required>
                    </div>

                    {{-- Data prevista --}}
                    <div class="col-md-6">
                        <label for="data_final_prevista" class="form-label">Data de devolução prevista</label>
                        <input type="date" name="data_final_prevista" id="data_final_prevista"
                               class="form-control"
                               value="{{ old('data_final_prevista') }}" required>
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
