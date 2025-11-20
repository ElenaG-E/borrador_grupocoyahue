<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auditoría y Logs - Grupo Coyahue</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .header-bg { background-color: #f97316; } 
    </style>
</head>
<body>
    <div class="header-bg p-4 text-white">
        <h1 class="text-2xl font-bold">Módulo de Auditoría y Trazabilidad</h1>
    </div>

    <div class="container mx-auto p-4 sm:p-8">
        <h2 class="text-xl sm:text-2xl font-semibold mb-6">Historial de Actividad del Sistema</h2>

        <!-- Pestañas de Filtro y Visualización -->
        <div class="mb-6 flex space-x-4 border-b border-gray-300">
            <button onclick="showLogs('user')" class="py-2 px-4 font-semibold text-sm text-gray-700 border-b-2 border-orange-500 hover:text-orange-500 focus:outline-none">
                Logs de Usuario (Seguridad)
            </button>
            <button onclick="showLogs('equipo')" class="py-2 px-4 font-semibold text-sm text-gray-500 hover:text-orange-500 focus:outline-none">
                Historial de Equipos (Traslado)
            </button>
        </div>

        <!-- FORMULARIO DE FILTROS (Común para ambos) -->
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <h3 class="text-lg font-bold mb-4">Opciones de Filtro</h3>
            <form id="filterForm" class="grid grid-cols-1 md:grid-cols-4 gap-4" onsubmit="return false;">
                
                <input type="hidden" id="logType" value="user">

                <select name="user_id" id="user_id" class="p-3 border rounded-lg">
                    <option value="">-- Filtrar por Usuario --</option>
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}">{{ $usuario->nombre }}</option>
                    @endforeach
                </select>

                <input type="text" name="accion" id="accion" placeholder="Filtrar por Acción (EJ: REGISTRO, ASIGNACION)" class="p-3 border rounded-lg md:col-span-2">
                
                <button type="button" onclick="loadLogs()" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 px-6 rounded-lg shadow-md w-full">
                    Buscar Logs
                </button>
            </form>
        </div>

        <!-- CONTENEDOR DE RESULTADOS (Las vistas parciales se cargarán aquí) -->
        <div id="resultsContainer" class="mt-8">
            <p class="text-center text-gray-500">Seleccione los filtros y presione 'Buscar Logs' para ver los resultados.</p>
        </div>
    </div>
    
    <script>
        const resultsContainer = document.getElementById('resultsContainer');
        const logTypeInput = document.getElementById('logType');

        function showLogs(type) {
            logTypeInput.value = type;
            // Estilos para la pestaña activa
            document.querySelectorAll('.border-b-2').forEach(btn => {
                btn.classList.remove('border-orange-500', 'text-orange-500');
                btn.classList.add('border-gray-300', 'text-gray-500');
            });
            event.target.classList.add('border-orange-500', 'text-orange-500');
            event.target.classList.remove('border-gray-300', 'text-gray-500');

            // Carga los logs iniciales al cambiar de pestaña
            loadLogs();
        }

        async function loadLogs() {
            const type = logTypeInput.value;
            const userId = document.getElementById('user_id').value;
            const accion = document.getElementById('accion').value;

            const url = (type === 'user') ? "{{ route('auditoria.user_logs') }}" : "{{ route('auditoria.equipo_logs') }}";
            
            resultsContainer.innerHTML = '<p class="text-center text-blue-500">Cargando...</p>';

            try {
                const response = await fetch(`${url}?user_id=${userId}&accion=${accion}`);
                if (!response.ok) throw new Error('Error al cargar los logs.');
                
                resultsContainer.innerHTML = await response.text();
            } catch (error) {
                resultsContainer.innerHTML = `<p class="text-center text-red-500">Error: No se pudo conectar con el servidor de auditoría.</p>`;
                console.error(error);
            }
        }

        // Cargar logs de usuario por defecto al iniciar
        window.onload = () => loadLogs();
    </script>
</body>
</html>
