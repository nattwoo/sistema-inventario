<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Inventario</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f7fb;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background:#24364b;
            padding:16px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar h2 {
            color:white;
            margin:0;
            font-size:20px;
        }

        .navbar a {
            color:white;
            text-decoration:none;
            margin-left:18px;
            font-weight:bold;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h1 {
            color:#2c3e50;
            margin-bottom:10px;
        }

        .subtitle {
            color:#7f8c8d;
            margin-bottom:30px;
        }

        .cards {
            display:grid;
            grid-template-columns: repeat(4, 1fr);
            gap:20px;
            margin-bottom:30px;
        }

        .card {
            padding:25px;
            border-radius:12px;
            color:white;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin:0;
            font-size:16px;
        }

        .card p {
            margin:10px 0 0;
            font-size:34px;
            font-weight:bold;
        }

        .blue { background:#3498db; }
        .green { background:#2ecc71; }
        .orange { background:#e67e22; }
        .dark { background:#2c3e50; }

        .quick-actions {
            display:flex;
            gap:15px;
            flex-wrap:wrap;
        }

        .btn {
            padding:12px 18px;
            border-radius:8px;
            text-decoration:none;
            color:white;
            font-weight:bold;
            display:inline-block;
        }

        .btn-dark { background:#24364b; }
        .btn-blue { background:#3498db; }
        .btn-orange { background:#e67e22; }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .navbar {
                flex-direction:column;
                gap:10px;
            }
        }

        @media (max-width: 600px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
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
    <h1>Panel principal</h1>
    <p class="subtitle">Resumen general del inventario del centro de cómputo.</p>

    <div class="cards">
        <div class="card blue">
            <h3>💻 Equipos registrados</h3>
            <p>{{ $totalEquipos }}</p>
        </div>

        <div class="card green">
            <h3>📍 Áreas registradas</h3>
            <p>{{ $totalUbicaciones }}</p>
        </div>

        <div class="card orange">
            <h3>🛠️ Mantenimientos</h3>
            <p>{{ $totalMantenimientos }}</p>
        </div>

        <div class="card dark">
            <h3>⚠️ En mantenimiento</h3>
            <p>{{ $equiposMantenimiento }}</p>
        </div>
    </div>

    <h2>Accesos rápidos</h2>

    <div class="quick-actions">
        <a href="{{ route('equipos.create') }}" class="btn btn-dark">+ Registrar equipo</a>
        <a href="{{ route('ubicaciones.create') }}" class="btn btn-blue">+ Registrar ubicación</a>
        <a href="{{ route('mantenimientos.create') }}" class="btn btn-orange">+ Registrar mantenimiento</a>
    </div>
</div>

</body>
</html>