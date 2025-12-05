<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestión de Asignaturas</title>
    <style>
        /* Reset y estilos base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            min-height: 100vh;
            padding: 30px 20px;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Encabezado */
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #2c3e50;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 0.95rem;
        }

        /* Cards */
        .card {
            background: #fff;
            border: 1px solid #ddd;
            padding: 25px;
            margin-bottom: 25px;
        }

        .card-title {
            color: #2c3e50;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        /* Formulario */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-weight: 500;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            font-size: 0.95rem;
            background: #fff;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #2c3e50;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 20px;
            border: none;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: #2c3e50;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1a252f;
        }

        /* Tabla */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead {
            background: #2c3e50;
        }

        th {
            color: #fff;
            padding: 12px 15px;
            text-align: left;
            font-weight: 500;
            font-size: 0.9rem;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            color: #333;
            font-size: 0.9rem;
        }

        tbody tr:hover {
            background-color: #f9f9f9;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badge para nivel */
        .nivel-badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid;
        }

        .nivel-basico {
            background: #e8f5e9;
            color: #2e7d32;
            border-color: #a5d6a7;
        }

        .nivel-intermedio {
            background: #fff8e1;
            color: #f57f17;
            border-color: #ffe082;
        }

        .nivel-avanzado {
            background: #ffebee;
            color: #c62828;
            border-color: #ef9a9a;
        }

        /* Mensaje vacío */
        .empty-message {
            text-align: center;
            padding: 30px 20px;
            color: #666;
        }

        .empty-message svg {
            width: 48px;
            height: 48px;
            margin-bottom: 12px;
            opacity: 0.4;
        }

        /* Alertas */
        .alert {
            padding: 12px 15px;
            margin-bottom: 15px;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }

        /* Contador */
        .contador {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #2c3e50;
            color: #fff;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            font-size: 0.8rem;
            font-weight: 500;
            margin-left: 8px;
        }

        /* Animación de carga */
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .spinner {
            width: 30px;
            height: 30px;
            border: 3px solid #ddd;
            border-top-color: #2c3e50;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Encabezado -->
        <div class="header">
            <h1>Gestión de Asignaturas</h1>
            <p>Sistema de administración de asignaturas académicas</p>
        </div>

        <!-- Formulario de Creación -->
        <div class="card">
            <h2 class="card-title">Crear Nueva Asignatura</h2>
            
            <div id="alertContainer"></div>

            <form id="formAsignatura" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre de la Asignatura</label>
                        <input type="text" 
                               id="nombre" 
                               name="nombre" 
                               placeholder="Ej: Programación Web" 
                               required>
                    </div>
                    <div class="form-group">
                        <label for="nivel">Nivel</label>
                        <select id="nivel" name="nivel" required>
                            <option value="">Seleccionar nivel...</option>
                            <option value="Básico">Básico</option>
                            <option value="Intermedio">Intermedio</option>
                            <option value="Avanzado">Avanzado</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Crear Asignatura
                </button>
            </form>
        </div>

        <!-- Tabla de Asignaturas -->
        <div class="card">
            <h2 class="card-title">
                Listado de Asignaturas
                <span class="contador" id="contadorAsignaturas">{{ count($asignaturas) }}</span>
            </h2>

            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p style="margin-top: 10px; color: #718096;">Cargando...</p>
            </div>

            <div class="table-container" id="tableContainer">
                @if(count($asignaturas) > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Nivel</th>
                                <th>Fecha de Creación</th>
                            </tr>
                        </thead>
                        <tbody id="tablaAsignaturas">
                            @foreach($asignaturas as $asignatura)
                                <tr>
                                    <td>{{ $asignatura->id }}</td>
                                    <td><strong>{{ $asignatura->nombre }}</strong></td>
                                    <td>
                                        @php
                                            $nivelClass = 'nivel-basico';
                                            if($asignatura->nivel == 'Intermedio') $nivelClass = 'nivel-intermedio';
                                            if($asignatura->nivel == 'Avanzado') $nivelClass = 'nivel-avanzado';
                                        @endphp
                                        <span class="nivel-badge {{ $nivelClass }}">
                                            {{ $asignatura->nivel }}
                                        </span>
                                    </td>
                                    <td>{{ $asignatura->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-message" id="emptyMessage">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <p>No hay asignaturas registradas.</p>
                        <p style="font-size: 0.9rem; margin-top: 8px;">¡Crea la primera usando el formulario de arriba!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.getElementById('formAsignatura').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const form = e.target;
            const nombre = document.getElementById('nombre').value;
            const nivel = document.getElementById('nivel').value;
            const alertContainer = document.getElementById('alertContainer');
            const loading = document.getElementById('loading');
            const submitBtn = form.querySelector('button[type="submit"]');
            
            // Limpiar alertas anteriores
            alertContainer.innerHTML = '';
            
            // Mostrar loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="spinner" style="width:20px;height:20px;border-width:2px;"></div> Creando...';
            
            try {
                const response = await fetch('/asignaturas', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ nombre, nivel })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    // Mostrar alerta de éxito
                    alertContainer.innerHTML = `
                        <div class="alert alert-success">
                            ✅ ${data.mensaje}
                        </div>
                    `;
                    
                    // Limpiar formulario
                    form.reset();
                    
                    // Recargar la página para mostrar la nueva asignatura
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    throw new Error(data.message || 'Error al crear la asignatura');
                }
            } catch (error) {
                alertContainer.innerHTML = `
                    <div class="alert alert-error">
                        ❌ Error: ${error.message}
                    </div>
                `;
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = `
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Crear Asignatura
                `;
            }
        });
    </script>
</body>
</html>
