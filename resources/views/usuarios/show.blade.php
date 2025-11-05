<!DOCTYPE html>
<html>
<head>
    <title>Detalhes do Usuário</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <h1>Detalhes do Usuário</h1>

    <div class="card p-3">
        <p><strong>ID:</strong> {{ $usuario->id }}</p>
        <p><strong>Nome:</strong> {{ $usuario->nome }}</p>
        <p><strong>Email:</strong> {{ $usuario->email }}</p>
    </div>

    <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-primary mt-3">Editar</a>
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary mt-3">Voltar</a>

</body>
</html>
