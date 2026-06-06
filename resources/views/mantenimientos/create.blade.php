<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Reporte Técnico</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fb; padding: 20px; }
        .form-card { max-width: 550px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #2c3e50; margin-bottom: 25px; font-size: 20px; border-bottom: 2px solid #f2f2f2; padding-bottom: 10px; }
        label { display: block; margin-bottom: 6px; color: #34495e; font-weight: 500; font-size: 14px; }
        input, select, textarea { width: 95%; padding: 10px; margin-bottom: 18px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 15px; font-family: inherit; }
        input:focus, select:focus, textarea:focus { border-color: #e67e22; outline: none; }
        .btn { padding: 12px 20px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer; font-size: 15px; width: 100%; }
        .btn-submit { background-color: #e67e22; color: white; }
        .btn-back { background-color: #95a5a6; color: white; text-align: center; text-decoration: none; display: inline-block; width: 92%; margin-top: 10px; padding: 10px 20px; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>🛠️ Registrar Reporte de Servicio</h2>

    <form action="{{ route('mantenimientos.store') }}" method="POST">
        @csrf
        
        <label for="id_equipo">Seleccionar Equipo del Inventario:</label>
        <select id="id_equipo" name="id_equipo" required>
            <option value="">-- Elige el equipo por S/N --</option>
            @foreach($equipos as $e)
                <option value="{{ $e->id_equipo }}">{{ $e->tipo_equipo }} - {{ $e->marca }} (S/N: {{ $e->num_serie }})</option>
            @endforeach
        </select>

        <label for="tipo_mantenimiento">Tipo de Soporte:</label>
        <select id="tipo_mantenimiento" name="tipo_mantenimiento" required>
            <option value="Preventivo">Mantenimiento Preventivo</option>
            <option value="Correctivo">Mantenimiento Correctivo</option>
        </select>

        <label for="fecha_mantenimiento">Fecha de Ejecución:</label>
        <input type="date" id="fecha_mantenimiento" name="fecha_mantenimiento" value="{{ date('Y-m-d') }}" required>

        <label for="descripcion_falla">Diagnóstico Inicial / Falla:</label>
        <textarea id="descripcion_falla" name="descripcion_falla" rows="3" placeholder="Describe el estado físico o el software reportado..." required></textarea>

        <label for="acciones_realizadas">Acciones y Correcciones Realizadas:</label>
        <textarea id="acciones_realizadas" name="acciones_realizadas" rows="3" placeholder="Ej. Limpieza interna, cambio de pasta térmica, reinstalación de SO..." required></textarea>

        <button type="submit" class="btn btn-submit">Guardar Reporte Técnico</button>
        <a href="{{ route('mantenimientos.index') }}" class="btn btn-back">Cancelar y Volver</a>
    </form>
</div>

</body>
</html>