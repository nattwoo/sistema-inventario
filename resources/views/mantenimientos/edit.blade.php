<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Reporte Técnico</title>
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
    <h2>✏️ Editar Reporte de Servicio #{{ $mantenimiento->id_mantenimiento }}</h2>

    <form action="{{ route('mantenimientos.update', $mantenimiento->id_mantenimiento) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label for="id_equipo">Equipo Asociado:</label>
        <select id="id_equipo" name="id_equipo" required>
            @foreach($equipos as $e)
                <option value="{{ $e->id_equipo }}" {{ $mantenimiento->id_equipo == $e->id_equipo ? 'selected' : '' }}>
                    {{ $e->tipo_equipo }} - {{ $e->marca }} (S/N: {{ $e->num_serie }})
                </option>
            @endforeach
        </select>

        <label for="tipo_mantenimiento">Tipo de Soporte:</label>
        <select id="tipo_mantenimiento" name="tipo_mantenimiento" required>
            <option value="Preventivo" {{ $mantenimiento->tipo_mantenimiento == 'Preventivo' ? 'selected' : '' }}>Mantenimiento Preventivo</option>
            <option value="Correctivo" {{ $mantenimiento->tipo_mantenimiento == 'Correctivo' ? 'selected' : '' }}>Mantenimiento Correctivo</option>
        </select>

        <label for="fecha_mantenimiento">Fecha de Ejecución:</label>
        <input type="date" id="fecha_mantenimiento" name="fecha_mantenimiento" value="{{ $mantenimiento->fecha_mantenimiento }}" required>

        <label for="descripcion_falla">Diagnóstico Inicial / Falla:</label>
        <textarea id="descripcion_falla" name="descripcion_falla" rows="3" required>{{ $mantenimiento->descripcion_falla }}</textarea>

        <label for="acciones_realizadas">Acciones y Correcciones Realizadas:</label>
        <textarea id="acciones_realizadas" name="acciones_realizadas" rows="3" required>{{ $mantenimiento->acciones_realizadas }}</textarea>

        <button type="submit" class="btn btn-update">Actualizar Reporte</button>
        <a href="{{ route('mantenimientos.index') }}" class="btn btn-back">Volver al Historial</a>
    </form>
</div>

</body>
</html>