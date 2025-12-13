@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Editar Piscina</h1>

    <form action="{{ route('piscinas.update', $piscina->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nome</label>
        <input type="text" name="nome" value="{{ $piscina->nome }}" class="form-control" required>

        <label>Tipo</label>
        <input type="text" name="tipo" value="{{ $piscina->tipo }}" class="form-control" required>

        <label>Preço</label>
        <input type="number" step="0.01" name="preco" value="{{ $piscina->preco }}" class="form-control" required>

        <button class="btn btn-primary mt-3">Atualizar</button>
    </form>

</div>
@endsection
