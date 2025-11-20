@extends('layout')

@section('title', 'Editar Categoria')

@section('content')
<div class="header">
    <h1>✏️ Editar Categoria</h1>
    <a href="{{ route('categorias.index') }}" class="btn btn-secondary">← Voltar</a>
</div>

<form action="{{ route('categorias.update', $categoria) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label>Nome *</label>
        <input type="text" name="nome" required value="{{ old('nome', $categoria->nome) }}">
    </div>

    <div class="form-group">
        <label>Descrição</label>
        <textarea name="descricao">{{ old('descricao', $categoria->descricao) }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">💾 Atualizar</button>
</form>
@endsection
