<?php

namespace App\Http\Controllers;

use App\Models\Carro;
use Illuminate\Http\Request;

class CarroController extends Controller
{
    public function index()
    {
        $carros = Carro::all();
        return view ('carros.index', compact('carros'));
    }

    public function create()
    {
        return view ('carros.create');
    }

    public function store(Request $request)
    {
            $validated = $request->validate([
            'modelo' => 'required|string|min:3',
            'placa' => 'required|string|size:7|unique:carros,placa',
            'ano' => 'required|integer|digits:4',
            'marca' => 'required|string|min:3',
            'preco_diaria' => 'required|numeric|min:0',
            'descricao' => 'nullable|string',
        ]);

        Carro::create($validated);

        return redirect()->route('carros.index')->with('success', 'Veículo cadastrado com sucesso!');
    }

    public function edit(Carro $carro)
    {
        return view('carros.edit', compact('carro'));
    }

    public function update(Request $request, Carro $carro)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|min:3',
            'placa' => 'required|string|min:3|unique:carros,placa,' . $carro->id,
            'ano' => 'required|integer|digits:4',
            'marca' => 'required|string|min:3',
            'preco_diaria' => 'required|numeric|min:0',
            'descricao' => 'nullable|string',
            'status' => 'required|in:disponivel,alugado,manutencao'
        ]);

        $carro->update($validated);

        return redirect()-> route('carros.index');

    }

    public function destroy(Carro $carro)
    {
        $carro->delete();

        return redirect()-> route('carros.index');
    }
}
