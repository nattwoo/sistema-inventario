<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Mantenimientos</title>

    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fb; margin: 0; padding: 0; }
        .navbar { background:#24364b; padding:16px 40px; display:flex; justify-content:space-between; align-items:center; }
        .navbar h2 { color:white; margin:0; font-size:20px; }
        .navbar a { color:white; text-decoration:none; margin-left:18px; font-weight:bold; }
        .navbar a:hover { text-decoration:underline; }

        .container { max-width: 1200px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h1 { color: #2c3e50; font-size: 24px; margin-bottom: 20px; }

        .btn { padding: 10px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; border: none; cursor: pointer; }
        .btn-primary { background-color: #e67e22; color: white; margin-bottom: 20px; }
        .btn-warning { background-color: #f1c40f; color: #2c3e50; padding: 6px 12px; }
        .btn-danger { background-color: #e74c3c; color: white; padding: 6px 12px; }

        .search-box { margin:20px 0; display:flex; gap:10px; }
        .search-box input { flex:1; padding:10px; border:2px solid #ddd; border-radius:6px; }

        .alert { padding: 12px; background-color: #d4edda; color: #155724; border-radius: 6px; margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e0e0e0; font-size: 14px; }
        th { background-color: #f8f9fa; color: #7f8c8d; text-transform: uppercase; }

        .actions { display: flex; gap: 8px; }
        .fecha { color: #3498db; font-weight: bold; }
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
    <h1>🛠️ Historial de Mantenimiento Técnico</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <a href="{{ route('mantenimientos.create') }}" class="btn btn-primary">
        + Registrar Reporte Técnico
    </a>

    <form method="GET" action="{{ route('mantenimientos.index') }}" class="search-box">
        <input
            type="text"
            name="buscar"
            value="{{ $buscar ?? '' }}"
            placeholder="🔍 Buscar por equipo, número de serie, servicio o fecha..."
        >

        <button type="submit" class="btn btn-primary">
            Buscar
        </button>

        <a href="{{ route('mantenimientos.index') }}" class="btn btn-primary">
            Limpiar
        </a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Equipo</th>
                <th>Número de Serie</th>
                <th>Tipo de Servicio</th>
                <th>Falla Reportada</th>
                <th>Acciones Realizadas</th>
                <th>Operaciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($mantenimientos as $m)
                <tr>
                    <td class="fecha">{{ $m->fecha_mantenimiento }}</td>
                    <td>{{ $m->equipo->tipo_equipo ?? 'Sin equipo' }}</td>
                    <td>{{ $m->equipo->num_serie ?? 'N/A' }}</td>
                    <td>{{ $m->tipo_mantenimiento }}</td>
                    <td>{{ $m->descripcion_falla }}</td>
                    <td>{{ $m->acciones_realizadas }}</td>

                    <td class="actions">
                        <a href="{{ route('mantenimientos.edit', $m->id_mantenimiento) }}" class="btn btn-warning">
                            Editar
                        </a>

                        <form action="{{ route('mantenimientos.destroy', $m->id_mantenimiento) }}" method="POST" onsubmit="return confirm('¿Desea eliminar este mantenimiento?')">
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
                        No se encontraron registros de mantenimiento.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>