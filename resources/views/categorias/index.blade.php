@extends('layout')

@section('title', 'Lista de Categorias')

@section('content')
<div class="header">
    <h1>📂 Categorias</h1>
    <a href="{{ route('categorias.create') }}" class="btn btn-primary">+ Nova Categoria</a>
</div>

@if(session('success'))
    <div class="alert">✅ {{ session('success') }}</div>
@endif

@if($categorias->count())
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Criado em</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categorias as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td><strong>{{ $cat->nome }}</strong></td>
                <td>{{ Str::limit($cat->descricao, 50) }}</td>
                <td>{{ $cat->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('categorias.edit', $cat) }}" class="btn btn-warning">✏️ Editar</a>
                        <form action="{{ route('categorias.destroy', $cat) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Excluir?')">🗑️ Excluir</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p style="text-align:center; padding:60px; color:#718096;">Nenhuma categoria cadastrada.</p>
@endif
@endsection
