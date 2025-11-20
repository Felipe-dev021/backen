@extends('layout')

@section('title', 'Nova Categoria')

@section('content')
<div class="header">
    <h1>➕ Nova Categoria</h1>
    <a href="{{ route('categorias.index') }}" class="btn btn-secondary">← Voltar</a>
</div>

<form action="{{ route('categorias.store') }}" method="POST">
    @csrf
    
    <div class="form-group">
        <label>Nome *</label>
        <input type="text" name="nome" required value="{{ old('nome') }}">
    </div>

    <div class="form-group">
        <label>Descrição</label>
        <textarea name="descricao">{{ old('descricao') }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">💾 Salvar</button>
</form>
@endsection
