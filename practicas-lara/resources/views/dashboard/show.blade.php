<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Usuario</title>
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, sans-serif; background-color: #0d0d0d; color: #e4e4e7; max-width: 600px; margin: 40px auto; padding: 0 20px; }
        .card { background:#1a1a1a; border-left:4px solid #3f3f46; border-radius:8px; padding:24px; }
        .card p  { margin: 8px 0; }
        .card strong { color:#a1a1aa; }
        a { display:inline-block; margin-top:20px; color:#a1a1aa; text-decoration:none; }
        a:hover { color:#f4f4f5; text-decoration:underline; }
    </style>
</head>
<body>

    <h1>Detalle del Usuario</h1>

    <div class="card">
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Nombre:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Registrado:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <a href="{{ route('dashboard') }}">&larr; Volver al dashboard</a>

</body>
</html>
