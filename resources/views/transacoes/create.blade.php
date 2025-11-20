@extends('transacoes.layout')

@section('title', 'Nova Transação')

@section('content')
<div class="header">
    <h1>➕ Nova Transação</h1>
    <a href="{{ route('transacoes.index') }}" class="btn btn-secondary">← Voltar</a>
</div>

<form action="{{ route('transacoes.store') }}" method="POST" style="max-width: 800px; margin: 0 auto;">
    @csrf
    
    <div class="form-group">
        <label>💳 Tipo de Transação *</label>
        <select name="tipo" required>
            <option value="">Selecione...</option>
            <option value="receita" {{ old('tipo') == 'receita' ? 'selected' : '' }}>💵 Receita (Entrada)</option>
            <option value="despesa" {{ old('tipo') == 'despesa' ? 'selected' : '' }}>💸 Despesa (Saída)</option>
        </select>
        @error('tipo')<small style="color: #f56565">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>📝 Descrição *</label>
        <input type="text" name="descricao" required value="{{ old('descricao') }}" placeholder="Ex: Salário, Aluguel, Compras...">
        @error('descricao')<small style="color: #f56565">{{ $message }}</small>@enderror
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="form-group">
            <label>📂 Categoria *</label>
            <select name="categoria" required>
                <option value="">Selecione...</option>
                <optgroup label="Receitas">
                    <option value="Salário" {{ old('categoria') == 'Salário' ? 'selected' : '' }}>Salário</option>
                    <option value="Freelance" {{ old('categoria') == 'Freelance' ? 'selected' : '' }}>Freelance</option>
                    <option value="Investimentos" {{ old('categoria') == 'Investimentos' ? 'selected' : '' }}>Investimentos</option>
                    <option value="Outros" {{ old('categoria') == 'Outros' ? 'selected' : '' }}>Outros</option>
                </optgroup>
                <optgroup label="Despesas">
                    <option value="Alimentação" {{ old('categoria') == 'Alimentação' ? 'selected' : '' }}>Alimentação</option>
                    <option value="Transporte" {{ old('categoria') == 'Transporte' ? 'selected' : '' }}>Transporte</option>
                    <option value="Moradia" {{ old('categoria') == 'Moradia' ? 'selected' : '' }}>Moradia</option>
                    <option value="Saúde" {{ old('categoria') == 'Saúde' ? 'selected' : '' }}>Saúde</option>
                    <option value="Educação" {{ old('categoria') == 'Educação' ? 'selected' : '' }}>Educação</option>
                    <option value="Lazer" {{ old('categoria') == 'Lazer' ? 'selected' : '' }}>Lazer</option>
                    <option value="Contas" {{ old('categoria') == 'Contas' ? 'selected' : '' }}>Contas</option>
                    <option value="Compras" {{ old('categoria') == 'Compras' ? 'selected' : '' }}>Compras</option>
                </optgroup>
            </select>
            @error('categoria')<small style="color: #f56565">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
            <label>💰 Valor (R$) *</label>
            <input type="number" name="valor" step="0.01" min="0.01" required value="{{ old('valor') }}" placeholder="0,00">
            @error('valor')<small style="color: #f56565">{{ $message }}</small>@enderror
        </div>
    </div>

    <div class="form-group">
        <label>📅 Data *</label>
        <input type="date" name="data" required value="{{ old('data', date('Y-m-d')) }}">
        @error('data')<small style="color: #f56565">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>📋 Observação (opcional)</label>
        <textarea name="observacao" placeholder="Detalhes adicionais...">{{ old('observacao') }}</textarea>
        @error('observacao')<small style="color: #f56565">{{ $message }}</small>@enderror
    </div>

    <button type="submit" class="btn btn-success" style="width: 100%; padding: 15px; font-size: 16px;">💾 Salvar Transação</button>
</form>
@endsection
