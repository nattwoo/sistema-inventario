<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Ubicaciones</title>

    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fb; margin: 0; padding: 0; }
        .navbar { background:#24364b; padding:16px 40px; display:flex; justify-content:space-between; align-items:center; }
        .navbar h2 { color:white; margin:0; font-size:20px; }
        .navbar a { color:white; text-decoration:none; margin-left:18px; font-weight:bold; }
        .navbar a:hover { text-decoration:underline; }

        .container { max-width: 900px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h1 { color: #2c3e50; font-size: 24px; margin-bottom: 20px; }

        .btn { padding: 10px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; border: none; cursor: pointer; }
        .btn-primary { background-color: #3498db; color: white; margin-bottom: 20px; }
        .btn-warning { background-color: #f1c40f; color: #2c3e50; padding: 6px 12px; }
        .btn-danger { background-color: #e74c3c; color: white; padding: 6px 12px; }

        .search-box { margin:20px 0; display:flex; gap:10px; }
        .search-box input { flex:1; padding:10px; border:2px solid #ddd; border-radius:6px; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e0e0e0; }
        th { background-color: #f8f9fa; color: #7f8c8d; font-size: 14px; text-transform: uppercase; }

        .alert { padding: 12px; background-color: #d4edda; color: #155724; border-radius: 6px; margin-bottom: 20px; }
        .actions { display: flex; gap: 8px; }
    </style>
</head>
<body>

<nav class="navbar">
    <h2>📦 Sistema de Inventario</h2>
    <div>
        <a href="{{ route('dashboard') }}">🏠 Inicio</a>
        <a href="{{ route('equipos.index') }}">💻 Equipos</a>
        <a href="{{ route('ubicaciones.index') }}">📍 Ubicaciones</a>
        <a href="{{ route('mantenimientos.index') }}">🛠️ Mantenimientos</a>
    </div>
</nav>

<div class="container">
    <h1>📍 Áreas del Centro de Cómputo</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <a href="{{ route('ubicaciones.create') }}" class="btn btn-primary">
        + Registrar Nueva Área
    </a>

    <form method="GET" action="{{ route('ubicaciones.index') }}" class="search-box">
        <input
            type="text"
            name="buscar"
            value="{{ $buscar ?? '' }}"
            placeholder="🔍 Buscar por nombre del área o capacidad..."
        >

        <button type="submit" class="btn btn-primary">
            Buscar
        </button>

        <a href="{{ route('ubicaciones.index') }}" class="btn btn-primary">
            Limpiar
        </a>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Área / Sala</th>
                <th>Capacidad Máxima</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($ubicaciones as $u)
                <tr>
                    <td>{{ $u->id_ubicacion }}</td>
                    <td><strong>{{ $u->nombre_area }}</strong></td>
                    <td>{{ $u->capacidad }} equipos</td>
                    <td class="actions">
                        <a href="{{ route('ubicaciones.edit', $u->id_ubicacion) }}" class="btn btn-warning">
                            Editar
                        </a>

                        <form action="{{ route('ubicaciones.destroy', $u->id_ubicacion) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta ubicación?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding:20px;">
                        No se encontraron áreas registradas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>