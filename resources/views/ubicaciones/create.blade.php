<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Área</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fb; padding: 40px; }
        .form-card { max-width: 450px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #2c3e50; margin-bottom: 25px; font-size: 20px; }
        label { display: block; margin-bottom: 8px; color: #34495e; font-weight: 500; }
        input { width: 93%; padding: 10px; margin-bottom: 20px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 15px; }
        input:focus { border-color: #3498db; outline: none; }
        .btn { padding: 12px 20px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer; font-size: 15px; width: 100%; }
        .btn-submit { background-color: #2ecc71; color: white; }
        .btn-back { background-color: #95a5a6; color: white; text-align: center; text-decoration: none; display: inline-block; width: 91%; margin-top: 10px; padding: 10px 20px; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>➕ Agregar Nueva Ubicación</h2>

    <form action="{{ route('ubicaciones.store') }}" method="POST">
        @csrf <label for="nombre_area">Nombre del Área / Laboratorio:</label>
        <input type="text" id="nombre_area" name="nombre_area" placeholder="Ej. Laboratorio de Redes" required>

        <label for="capacidad">Capacidad de Equipos:</label>
        <input type="number" id="capacidad" name="capacidad" placeholder="Ej. 25" required>

        <button type="submit" class="btn btn-submit">Guardar Ubicación</button>
        <a href="{{ route('ubicaciones.index') }}" class="btn btn-back">Cancelar y Volver</a>
    </form>
</div>

</body>
</html>