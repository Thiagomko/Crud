@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Criar Piscina</h1>

    <form action="{{ route('piscinas.store') }}" method="POST">
        @csrf

        <label>Nome</label>
        <input type="text" name="nome" class="form-control" required>

        <label>Tipo</label>
        <input type="text" name="tipo" class="form-control" required>

        <label>Preço</label>
        <input type="number" step="0.01" name="preco" class="form-control" required>

        <button class="btn btn-success mt-3">Salvar</button>
    </form>

</div>
@endsection
