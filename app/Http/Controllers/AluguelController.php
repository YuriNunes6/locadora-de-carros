<?php

namespace App\Http\Controllers;

use App\Models\Aluguel;
use App\Models\Carro;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AluguelController extends Controller
{
    // Index - lista todos os alugueis
    public function index()
    {
        $aluguels = Aluguel::with(['cliente', 'carro'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('alugueis.index', [
            'alugueis' => $aluguels
        ]);
    }

    // Create - formulário
    public function create()
    {
        $clientes = Cliente::all();
        $carros = Carro::where('status', 'disponivel')->get();

        return view('alugueis.create', [
            'clientes' => $clientes,
            'carros' => $carros
        ]);
    }

    // Store - salvar novo aluguel
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'carro_id' => 'required|exists:carros,id',
            'data_inicio' => 'required|date',
            'data_final_prevista' => 'required|date|after_or_equal:data_inicio',
        ]);

        $carro = Carro::findOrFail($request->carro_id);

        if ($carro->status !== 'disponivel') {
            return redirect()->back()
                ->withErrors(['carro_id' => 'Carro não está disponível para aluguel'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $carro) {
            $aluguel = Aluguel::create([
                'cliente_id' => $request->cliente_id,
                'carro_id' => $carro->id,
                'data_inicio' => $request->data_inicio,
                'data_final_prevista' => $request->data_final_prevista,
                'status' => 'aberto',
            ]);

            // carro vira alugado
            $carro->update(['status' => 'alugado']);
        });

        return redirect()->route('alugueis.index')
            ->with('sucesso', 'Aluguel cadastrado com sucesso');
    }

    // Edit - formulário de edição
    public function edit(Aluguel $aluguel)
    {
        if ($aluguel->status !== 'aberto') {
            return redirect()->route('alugueis.index')
                ->with('erro', 'Somente aluguéis em aberto podem ser editados');
        }

        return view('alugueis.edit', [
            'aluguel' => $aluguel,
            'clientes' => Cliente::all(),
            'carros' => Carro::all()
        ]);
    }

    // Update - atualizar aluguel
    public function update(Request $request, Aluguel $aluguel)
    {
        if ($aluguel->status !== 'aberto') {
            return redirect()->route('alugueis.index')
                ->with('erro', 'Somente aluguéis em aberto podem ser atualizados');
        }

        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'carro_id' => 'required|exists:carros,id',
            'data_inicio' => 'required|date',
            'data_final_prevista' => 'required|date|after_or_equal:data_inicio',
            'status' => 'required|in:aberto,finalizado,cancelado',
            'data_final_entregue' => 'nullable|date|after_or_equal:data_inicio',
        ]);

        DB::transaction(function () use ($request, $aluguel) {

            // Atualiza carro se for diferente
            if ($request->carro_id != $aluguel->carro_id) {
                $novoCarro = Carro::findOrFail($request->carro_id);
                if ($novoCarro->status !== 'disponivel') {
                    throw new \Exception('Novo carro não está disponível');
                }

                // carro antigo volta a ficar disponível
                $aluguel->carro->update(['status' => 'disponivel']);
                // carro novo vira alugado
                $novoCarro->update(['status' => 'alugado']);
            }

            // Atualiza aluguel
            $aluguel->update([
                'cliente_id' => $request->cliente_id,
                'carro_id' => $request->carro_id,
                'data_inicio' => $request->data_inicio,
                'data_final_prevista' => $request->data_final_prevista,
                'data_final_entregue' => $request->status === 'finalizado' ? ($request->data_final_entregue ?? now()) : null,
                'status' => $request->status,
            ]);

            // se finalizado, carro volta para disponível
            if ($request->status === 'finalizado') {
                $aluguel->carro->update(['status' => 'disponivel']);
            }
        });

        return redirect()->route('alugueis.index')
            ->with('sucesso', 'Aluguel atualizado com sucesso');
    }

    // Destroy - cancelar aluguel
    public function destroy(Aluguel $aluguel)
    {
        DB::transaction(function () use ($aluguel) {
            $aluguel->carro->update(['status' => 'disponivel']);
            
            $aluguel->delete();
        });

        return redirect()->route('alugueis.index')
            ->with('sucesso', 'Aluguel removido com sucesso');
    }
}
