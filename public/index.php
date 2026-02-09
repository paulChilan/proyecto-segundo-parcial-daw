<?php

    require_once __DIR__ . "/../app/controllers/linkController.php";

    $url = $_GET["url"] ?? "links/listar";
    $controller = new linkController();

    switch ($url) {
        case "links/listar":            
            $controller->listar(); 
            break;
        case "links/crearForm":            
            $controller->crearForm(); 
            break;
        case "links/crear":            
            $controller->crear(); 
            break;
        case "links/editarForm":            
            $controller->editarForm(); 
            break;
        case "links/actualizar":            
            $controller->actualizar(); 
            break;
        case "links/eliminar":            
            $controller->eliminar(); 
            break;
        
        default:
            http_response_code(404);
            echo "404 - pagina no encontrada";
         
    }

?>


















<!-- <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Jail - Cárcel de Enlaces</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .link-card { transition: all 0.3s ease; }
        .locked { filter: grayscale(1) blur(1px); pointer-events: none; opacity: 0.6; }
        .countdown { font-family: monospace; }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen p-8">

    <div class="max-w-4xl mx-auto">
        <header class="text-center mb-10">
            <h1 class="text-4xl font-bold text-red-500 mb-2">⚖️ LINK JAIL</h1>
            <p class="text-gray-400">Arresta tus enlaces y léelos solo cuando cumplan su condena.</p>
        </header>

        <section class="bg-gray-800 p-6 rounded-xl shadow-lg mb-10 border border-gray-700">
            <h2 class="text-xl font-semibold mb-4">Arrestar Nuevo Enlace</h2>
            <form id="linkForm" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" id="titulo" placeholder="Título del artículo" required 
                    class="bg-gray-700 border-none rounded p-2 focus:ring-2 focus:ring-red-500">
                <input type="url" id="url" placeholder="https://ejemplo.com" required 
                    class="bg-gray-700 border-none rounded p-2 focus:ring-2 focus:ring-red-500">
                <select id="tiempo" class="bg-gray-700 border-none rounded p-2 focus:ring-2 focus:ring-red-500">
                    <option value="1">1 Minuto (Prueba)</option>
                    <option value="60">1 Hora</option>
                    <option value="1440">24 Horas</option>
                </select>
                <button type="submit" class="md:col-span-3 bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded transition">
                    ENVIAR A LA CÁRCEL
                </button>
            </form>
        </section>

        <section>
            <h2 class="text-2xl font-bold mb-6 border-b border-gray-700 pb-2">Celdas de Aislamiento</h2>
            <div id="jailGrid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                </div>
        </section>
    </div>

    <script>
        let links = JSON.parse(localStorage.getItem('jail_links')) || [];

        const linkForm = document.getElementById('linkForm');
        const jailGrid = document.getElementById('jailGrid');

        // CREATE
        linkForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const newLink = {
                id: Date.now(),
                titulo: document.getElementById('titulo').value,
                url: document.getElementById('url').value,
                liberacion: Date.now() + (document.getElementById('tiempo').value * 60000),
                leido: false
            };
            links.push(newLink);
            saveAndRender();
            linkForm.reset();
        });

        // DELETE
        function deleteLink(id) {
            links = links.filter(l => l.id !== id);
            saveAndRender();
        }

        // UPDATE (Simular lectura)
        function markAsRead(id) {
            const link = links.find(l => l.id === id);
            if(link) {
                link.leido = !link.leido;
                saveAndRender();
            }
        }

        function saveAndRender() {
            localStorage.setItem('jail_links', JSON.stringify(links));
            render();
        }

        // READ
        function render() {
            jailGrid.innerHTML = '';
            const now = Date.now();

            links.forEach(link => {
                const isLocked = now < link.liberacion;
                const card = document.createElement('div');
                card.className = `link-card bg-gray-800 p-5 rounded-lg border-l-4 ${isLocked ? 'border-yellow-500' : 'border-green-500'} relative`;
                
                card.innerHTML = `
                    <div class="${isLocked ? 'locked' : ''}">
                        <h3 class="font-bold text-lg">${link.titulo}</h3>
                        <a href="${link.url}" target="_blank" class="text-blue-400 hover:underline text-sm break-all">${link.url}</a>
                    </div>
                    
                    <div class="mt-4 flex justify-between items-center">
                        <span class="countdown text-xs ${isLocked ? 'text-yellow-500' : 'text-green-500'} font-bold">
                            ${isLocked ? '🔒 BLOQUEADO' : '🔓 LIBERADO'}
                        </span>
                        <div class="flex gap-2">
                            <button onclick="deleteLink(${link.id})" class="text-gray-500 hover:text-red-500 text-sm px-2">Eliminar</button>
                            ${!isLocked ? `<button onclick="markAsRead(${link.id})" class="bg-green-600 text-xs py-1 px-2 rounded">${link.leido ? 'Leído ✓' : 'Marcar Leído'}</button>` : ''}
                        </div>
                    </div>
                `;
                jailGrid.appendChild(card);
            });
        }

        // Actualizar contadores cada segundo
        setInterval(render, 10000); // Se refresca cada 10 seg para no saturar, pero puedes bajarlo
        render();
    </script>
</body>
</html> -->



<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>en linea</h1>

</body>
</html> -->