@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Detalhes da Piscina</h1>

    <p><strong>ID:</strong> {{ $piscina->id }}</p>
    <p><strong>Nome:</strong> {{ $piscina->nome }}</p>
    <p><strong>Tipo:</strong> {{ $piscina->tipo }}</p>
    <p><strong>Preço:</strong> R$ {{ $piscina->preco }}</p>

    <a href="{{ route('piscinas.index') }}" class="btn btn-secondary">Voltar</a>

</div>
@endsection
