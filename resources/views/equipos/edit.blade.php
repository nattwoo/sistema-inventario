<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Ficha de Equipo</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fb; padding: 20px; }
        .form-card { max-width: 550px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #2c3e50; margin-bottom: 25px; font-size: 20px; border-bottom: 2px solid #f2f2f2; padding-bottom: 10px; }
        label { display: block; margin-bottom: 6px; color: #34495e; font-weight: 500; font-size: 14px; }
        input, select, textarea { width: 95%; padding: 10px; margin-bottom: 18px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 15px; font-family: inherit; }
        input:focus, select:focus, textarea:focus { border-color: #f1c40f; outline: none; }
        .btn { padding: 12px 20px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer; font-size: 15px; width: 100%; }
        .btn-update { background-color: #f1c40f; color: #2c3e50; }
        .btn-back { background-color: #95a5a6; color: white; text-align: center; text-decoration: none; display: inline-block; width: 92%; margin-top: 10px; padding: 10px 20px; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>✏️ Editar Ficha de Hardware #{{ $equipo->id_equipo }}</h2>

    <form action="{{ route('equipos.update', $equipo->id_equipo) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label for="tipo_equipo">Tipo de Dispositivo:</label>
        <select id="tipo_equipo" name="tipo_equipo" required>
            <option value="CPU" {{ $equipo->tipo_equipo == 'CPU' ? 'selected' : '' }}>CPU de Escritorio</option>
            <option value="Laptop" {{ $equipo->tipo_equipo == 'Laptop' ? 'selected' : '' }}>Laptop</option>
            <option value="Monitor" {{ $equipo->tipo_equipo == 'Monitor' ? 'selected' : '' }}>Monitor</option>
            <option value="Impresora" {{ $equipo->tipo_equipo == 'Impresora' ? 'selected' : '' }}>Impresora</option>
            <option value="Periférico" {{ $equipo->tipo_equipo == 'Periférico' ? 'selected' : '' }}>Periférico / Otro</option>
        </select>

        <label for="num_serie">Número de Serie (S/N):</label>
        <input type="text" id="num_serie" name="num_serie" value="{{ $equipo->num_serie }}" required>

        <div style="display: flex; gap: 15px;">
            <div style="flex: 1;">
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" value="{{ $equipo->marca }}" required>
            </div>
            <div style="flex: 1;">
                <label for="modelo">Modelo:</label>
                <input type="text" id="modelo" name="modelo" value="{{ $equipo->modelo }}" required>
            </div>
        </div>

        <label for="caracteristicas">Especificaciones Técnicas:</label>
        <textarea id="caracteristicas" name="caracteristicas" rows="3" required>{{ $equipo->caracteristicas }}</textarea>

        <label for="ubicacion_id">Reasignar Ubicación:</label>
        <select id="ubicacion_id" name="ubicacion_id" required>
            @foreach($ubicaciones as $u)
                <option value="{{ $u->id_ubicacion }}" {{ $equipo->ubicacion_id == $u->id_ubicacion ? 'selected' : '' }}>
                    {{ $u->nombre_area }}
                </option>
            @endforeach
        </select>

        <label for="estado">Estado Actual del Dispositivo:</label>
        <select id="estado" name="estado" required>
            <option value="Disponible" {{ $equipo->estado == 'Disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="En uso" {{ $equipo->estado == 'En uso' ? 'selected' : '' }}>En uso</option>
            <option value="En mantenimiento" {{ $equipo->estado == 'En mantenimiento' ? 'selected' : '' }}>En mantenimiento</option>
            <option value="Dado de baja" {{ $equipo->estado == 'Dado de baja' ? 'selected' : '' }}>Dado de baja</option>
        </select>

        <button type="submit" class="btn btn-update">Actualizar Cambios</button>
        <a href="{{ route('equipos.index') }}" class="btn btn-back">Volver al Inventario</a>
    </form>
</div>

</body>
</html>