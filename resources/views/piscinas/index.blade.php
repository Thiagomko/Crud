@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Lista de Piscinas</h1>

    <a href="{{ route('piscinas.create') }}" class="btn btn-primary mb-3">Cadastrar Nova Piscina</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Tipo</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            @foreach($piscinas as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->nome }}</td>
                    <td>{{ $p->tipo }}</td>
                    <td>R$ {{ $p->preco }}</td>
                    <td>
                        <a href="{{ route('piscinas.show', $p->id) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('piscinas.edit', $p->id) }}" class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('piscinas.destroy', $p->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endsection
