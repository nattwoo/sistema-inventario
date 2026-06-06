<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Equipo</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fb; margin: 0; padding: 0; }

        .navbar {
            background:#24364b;
            padding:16px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar h2 { color:white; margin:0; font-size:20px; }

        .navbar a {
            color:white;
            text-decoration:none;
            margin-left:18px;
            font-weight:bold;
        }

        .navbar a:hover { text-decoration:underline; }

        .form-card {
            max-width: 650px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h2 { color: #2c3e50; margin-bottom: 25px; font-size: 22px; border-bottom: 2px solid #f2f2f2; padding-bottom: 10px; }

        label { display: block; margin-bottom: 6px; color: #34495e; font-weight: 500; font-size: 14px; }

        input, select, textarea {
            width: 95%;
            padding: 10px;
            margin-bottom: 18px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 15px;
            font-family: inherit;
        }

        input:focus, select:focus, textarea:focus { border-color: #2c3e50; outline: none; }

        .btn {
            padding: 12px 20px;
            border-radius: 6px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-submit { background-color: #2c3e50; color: white; width: 100%; }
        .btn-back { background-color: #95a5a6; color: white; width: 94%; margin-top: 10px; }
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

<div class="form-card">
    <h2>➕ Registrar Ficha de Hardware</h2>

    <form action="{{ route('equipos.store') }}" method="POST">
        @csrf
        
        <label for="tipo_equipo">Tipo de dispositivo:</label>
        <select id="tipo_equipo" name="tipo_equipo" required>
            <option value="">-- Selecciona una categoría --</option>
            <option value="CPU">CPU de Escritorio</option>
            <option value="Laptop">Laptop</option>
            <option value="Monitor">Monitor</option>
            <option value="Impresora">Impresora</option>
            <option value="Periférico">Periférico / Otro</option>
        </select>

        <label for="num_serie">Número de serie:</label>
        <input type="text" id="num_serie" name="num_serie" placeholder="Ej. MXL1234XYZ" required>

        <div style="display: flex; gap: 15px;">
            <div style="flex: 1;">
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" placeholder="Ej. HP, Dell" required>
            </div>

            <div style="flex: 1;">
                <label for="modelo">Modelo:</label>
                <input type="text" id="modelo" name="modelo" placeholder="Ej. ProBook 450" required>
            </div>
        </div>

        <label for="caracteristicas">Especificaciones técnicas:</label>
        <textarea id="caracteristicas" name="caracteristicas" rows="3" placeholder="Ej. 16GB RAM, Core i7, 512GB SSD" required></textarea>

        <label for="ubicacion_id">Asignar área / ubicación:</label>
        <select id="ubicacion_id" name="ubicacion_id" required>
            <option value="">-- Selecciona el laboratorio de destino --</option>
            @foreach($ubicaciones as $u)
                <option value="{{ $u->id_ubicacion }}">
                    {{ $u->nombre_area }} (Capacidad: {{ $u->capacidad }})
                </option>
            @endforeach
        </select>

        <label for="estado">Estado inicial:</label>
        <select id="estado" name="estado" required>
            <option value="Disponible">Disponible</option>
            <option value="En uso">En uso</option>
            <option value="En mantenimiento">En mantenimiento</option>
        </select>

        <button type="submit" class="btn btn-submit">Dar de alta equipo</button>
        <a href="{{ route('equipos.index') }}" class="btn btn-back">← Cancelar y volver</a>
    </form>
</div>

</body>
</html>