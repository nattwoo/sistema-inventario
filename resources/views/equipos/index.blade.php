<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Catálogo de Hardware</title>

    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fb; margin: 0; padding: 0; }
        .navbar { background:#24364b; padding:16px 40px; display:flex; justify-content:space-between; align-items:center; }
        .navbar h2 { color:white; margin:0; font-size:20px; }
        .navbar a { color:white; text-decoration:none; margin-left:18px; font-weight:bold; }
        .navbar a:hover { text-decoration:underline; }

        .container { max-width: 1100px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h1 { color: #2c3e50; font-size: 24px; margin-bottom: 20px; }

        .btn { padding: 10px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; border: none; cursor: pointer; }
        .btn-primary { background-color: #2c3e50; color: white; margin-bottom: 20px; }
        .btn-warning { background-color: #f1c40f; color: #2c3e50; padding: 6px 12px; }
        .btn-danger { background-color: #e74c3c; color: white; padding: 6px 12px; }

        .search-box { margin:20px 0; display:flex; gap:10px; }
        .search-box input { flex:1; padding:10px; border:2px solid #ddd; border-radius:6px; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e0e0e0; font-size: 15px; }
        th { background-color: #f8f9fa; color: #7f8c8d; text-transform: uppercase; font-size: 13px; }

        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .bg-disponible { background-color: #2ecc71; color: white; }
        .bg-uso { background-color: #3498db; color: white; }
        .bg-mantenimiento { background-color: #e67e22; color: white; }
        .bg-baja { background-color: #95a5a6; color: white; }

        .alert { padding: 12px; background-color: #d4edda; color: #155724; border-radius: 6px; margin-bottom: 20px; }
        .actions { display: flex; gap: 6px; }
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
    <h1>💻 Catálogo de Hardware del Centro de Cómputo</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <a href="{{ route('equipos.create') }}" class="btn btn-primary">
        + Registrar Nuevo Equipo
    </a>

    <form method="GET" action="{{ route('equipos.index') }}" class="search-box">
        <input
            type="text"
            name="buscar"
            value="{{ $buscar ?? '' }}"
            placeholder="🔍 Buscar por serie, marca, modelo o tipo..."
        >

        <button type="submit" class="btn btn-primary">
            Buscar
        </button>

        <a href="{{ route('equipos.index') }}" class="btn btn-primary">
            Limpiar
        </a>
    </form>

    <table>
        <thead>
            <tr>
                <th>S/N</th>
                <th>Tipo / Modelo</th>
                <th>Marca</th>
                <th>Características principales</th>
                <th>Área / Ubicación</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($equipos as $e)
                <tr>
                    <td><code>{{ $e->num_serie }}</code></td>

                    <td>
                        <strong>{{ $e->tipo_equipo }}</strong><br>
                        <small style="color:#7f8c8d">{{ $e->modelo }}</small>
                    </td>

                    <td>{{ $e->marca }}</td>

                    <td>
                        <small>{{ $e->caracteristicas }}</small>
                    </td>

                    <td>
                        <span style="color: #2980b9; font-weight: 500;">
                            📍 {{ $e->ubicacion->nombre_area ?? 'Sin ubicación' }}
                        </span>
                    </td>

                    <td>
                        @php
                            $clase = 'bg-disponible';

                            if($e->estado == 'En uso') {
                                $clase = 'bg-uso';
                            }

                            if($e->estado == 'En mantenimiento') {
                                $clase = 'bg-mantenimiento';
                            }

                            if($e->estado == 'Dado de baja') {
                                $clase = 'bg-baja';
                            }
                        @endphp

                        <span class="badge {{ $clase }}">
                            {{ $e->estado }}
                        </span>
                    </td>

                    <td class="actions">
                        <a href="{{ route('equipos.edit', $e->id_equipo) }}" class="btn btn-warning">
                            Editar
                        </a>

                        <form action="{{ route('equipos.destroy', $e->id_equipo) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas dar de baja este componente?')">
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
                    <td colspan="7" style="text-align:center; padding:20px;">
                        No se encontraron equipos registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>