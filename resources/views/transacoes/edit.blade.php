@extends('transacoes.layout')

@section('title', 'Editar Transação')

@section('content')
<div class="header">
    <h1>✏️ Editar Transação</h1>
    <a href="{{ route('transacoes.index') }}" class="btn btn-secondary">← Voltar</a>
</div>

<form action="{{ route('transacoes.update', $transacao) }}" method="POST" style="max-width: 800px; margin: 0 auto;">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label>💳 Tipo de Transação *</label>
        <select name="tipo" required>
            <option value="">Selecione...</option>
            <option value="receita" {{ old('tipo', $transacao->tipo) == 'receita' ? 'selected' : '' }}>💵 Receita (Entrada)</option>
            <option value="despesa" {{ old('tipo', $transacao->tipo) == 'despesa' ? 'selected' : '' }}>💸 Despesa (Saída)</option>
        </select>
        @error('tipo')<small style="color: #f56565">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>📝 Descrição *</label>
        <input type="text" name="descricao" required value="{{ old('descricao', $transacao->descricao) }}" placeholder="Ex: Salário, Aluguel, Compras...">
        @error('descricao')<small style="color: #f56565">{{ $message }}</small>@enderror
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="form-group">
            <label>📂 Categoria *</label>
            <select name="categoria" required>
                <option value="">Selecione...</option>
                <optgroup label="Receitas">
                    <option value="Salário" {{ old('categoria', $transacao->categoria) == 'Salário' ? 'selected' : '' }}>Salário</option>
                    <option value="Freelance" {{ old('categoria', $transacao->categoria) == 'Freelance' ? 'selected' : '' }}>Freelance</option>
                    <option value="Investimentos" {{ old('categoria', $transacao->categoria) == 'Investimentos' ? 'selected' : '' }}>Investimentos</option>
                    <option value="Outros" {{ old('categoria', $transacao->categoria) == 'Outros' ? 'selected' : '' }}>Outros</option>
                </optgroup>
                <optgroup label="Despesas">
                    <option value="Alimentação" {{ old('categoria', $transacao->categoria) == 'Alimentação' ? 'selected' : '' }}>Alimentação</option>
                    <option value="Transporte" {{ old('categoria', $transacao->categoria) == 'Transporte' ? 'selected' : '' }}>Transporte</option>
                    <option value="Moradia" {{ old('categoria', $transacao->categoria) == 'Moradia' ? 'selected' : '' }}>Moradia</option>
                    <option value="Saúde" {{ old('categoria', $transacao->categoria) == 'Saúde' ? 'selected' : '' }}>Saúde</option>
                    <option value="Educação" {{ old('categoria', $transacao->categoria) == 'Educação' ? 'selected' : '' }}>Educação</option>
                    <option value="Lazer" {{ old('categoria', $transacao->categoria) == 'Lazer' ? 'selected' : '' }}>Lazer</option>
                    <option value="Contas" {{ old('categoria', $transacao->categoria) == 'Contas' ? 'selected' : '' }}>Contas</option>
                    <option value="Compras" {{ old('categoria', $transacao->categoria) == 'Compras' ? 'selected' : '' }}>Compras</option>
                </optgroup>
            </select>
            @error('categoria')<small style="color: #f56565">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
            <label>💰 Valor (R$) *</label>
            <input type="number" name="valor" step="0.01" min="0.01" required value="{{ old('valor', $transacao->valor) }}" placeholder="0,00">
            @error('valor')<small style="color: #f56565">{{ $message }}</small>@enderror
        </div>
    </div>

    <div class="form-group">
        <label>📅 Data *</label>
        <input type="date" name="data" required value="{{ old('data', $transacao->data->format('Y-m-d')) }}">
        @error('data')<small style="color: #f56565">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>📋 Observação (opcional)</label>
        <textarea name="observacao" placeholder="Detalhes adicionais...">{{ old('observacao', $transacao->observacao) }}</textarea>
        @error('observacao')<small style="color: #f56565">{{ $message }}</small>@enderror
    </div>

    <button type="submit" class="btn btn-success" style="width: 100%; padding: 15px; font-size: 16px;">💾 Atualizar Transação</button>
</form>
@endsection
