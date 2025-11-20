<?php

namespace App\Http\Controllers;

use App\Models\Transacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransacaoController extends Controller
{
    public function index()
    {
        $transacoes = Transacao::orderBy('data', 'desc')->get();
        
        $totalReceitas = Transacao::where('tipo', 'receita')->sum('valor');
        $totalDespesas = Transacao::where('tipo', 'despesa')->sum('valor');
        $saldo = $totalReceitas - $totalDespesas;
        
        $gastosPorCategoria = Transacao::where('tipo', 'despesa')
            ->select('categoria', DB::raw('SUM(valor) as total'))
            ->groupBy('categoria')
            ->get();
        
        return view('transacoes.index', compact(
            'transacoes',
            'totalReceitas',
            'totalDespesas',
            'saldo',
            'gastosPorCategoria'
        ));
    }

    public function create()
    {
        return view('transacoes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:receita,despesa',
            'descricao' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'data' => 'required|date',
            'observacao' => 'nullable|string',
        ]);

        Transacao::create($request->all());
        return redirect()->route('transacoes.index')->with('success', 'Transação adicionada com sucesso!');
    }

    public function edit(Transacao $transacao)
    {
        return view('transacoes.edit', compact('transacao'));
    }

    public function update(Request $request, Transacao $transacao)
    {
        $request->validate([
            'tipo' => 'required|in:receita,despesa',
            'descricao' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'data' => 'required|date',
            'observacao' => 'nullable|string',
        ]);

        $transacao->update($request->all());
        return redirect()->route('transacoes.index')->with('success', 'Transação atualizada com sucesso!');
    }

    public function destroy(Transacao $transacao)
    {
        $transacao->delete();
        return redirect()->route('transacoes.index')->with('success', 'Transação excluída com sucesso!');
    }
}
