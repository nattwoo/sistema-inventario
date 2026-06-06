<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Área</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fb; padding: 40px; }
        .form-card { max-width: 450px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #2c3e50; margin-bottom: 25px; font-size: 20px; }
        label { display: block; margin-bottom: 8px; color: #34495e; font-weight: 500; }
        input { width: 93%; padding: 10px; margin-bottom: 20px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 15px; }
        input:focus { border-color: #f1c40f; outline: none; }
        .btn { padding: 12px 20px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer; font-size: 15px; width: 100%; }
        .btn-update { background-color: #f1c40f; color: #2c3e50; }
        .btn-back { background-color: #95a5a6; color: white; text-align: center; text-decoration: none; display: inline-block; width: 91%; margin-top: 10px; padding: 10px 20px; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>✏️ Editar Ubicación #{{ $ubicacion->id_ubicacion }}</h2>

    <form action="{{ route('ubicaciones.update', $ubicacion->id_ubicacion) }}" method="POST">
        @csrf
        @method('PUT') <label for="nombre_area">Nombre de la Ubicación:</label>
        <input type="text" id="nombre_area" name="nombre_area" value="{{ $ubicacion->nombre_area }}" required>

        <label for="capacidad">Capacidad Máxima:</label>
        <input type="number" id="capacidad" name="capacidad" value="{{ $ubicacion->capacidad }}" required>

        <button type="submit" class="btn btn-update">Actualizar Cambios</button>
        <a href="{{ route('ubicaciones.index') }}" class="btn btn-back">Volver al Listado</a>
    </form>
</div>

</body>
</html>