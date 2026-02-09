<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procastikiller</title>
    <link rel="stylesheet" href="../../../public/css/estilos.css">
   <style>

        :root {
            --bg-body: #f8f9fa;
            --bg-table: #ffffff;
            --text-main: #222222;
            --text-light: #555555;
            --border: #cccccc;
            --th-bg: #e9ecef;
            --link: #0066cc;
            --link-hover: #003366;
            --accent: #6c757d;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg-body: #0f1117;
                --bg-table: #161b22;
                --text-main: #e6edf3;
                --text-light: #8b949e;
                --border: #30363d;
                --th-bg: #21262d;
                --link: #58a6ff;
                --link-hover: #79c0ff;
                --accent: #8b949e;
            }
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
                
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
        }

        header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }

        h1 {
            font-size: 2.8rem;
            margin-bottom: 0.4rem;
            color: var(--text-main);
        }

        h2 {
            font-size: 1.4rem;
            color: var(--text-light);
            font-weight: normal;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 1100px;
            margin: 0 auto 1.5rem;
            background-color: var(--bg-table);
            box-shadow: 0 2px 12px rgba(0,0,0,0.15);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            background-color: var(--th-bg);
            font-weight: 600;
            color: var(--text-main);
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.4px;
        }

        td {
            color: var(--text-light);
        }
                
        tr:hover {
            background-color: rgba(100, 150, 255, 0.08);
        }

        a {
            color: var(--link);
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            color: var(--link-hover);
            text-decoration: underline;
        }

        p {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            
            tr {
                margin-bottom: 1.5rem;
                border: 1px solid var(--border);
                border-radius: 8px;
            }
            
            td {
                border: none;
                border-bottom: 1px solid var(--border);
                position: relative;
                padding-left: 50%;
            }
            
            td:before {
                position: absolute;
                top: 12px;
                left: 14px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: var(--text-main);
            }
            
            td:nth-of-type(1):before { content: "ID"; }
            td:nth-of-type(2):before { content: "Título"; }
            td:nth-of-type(3):before { content: "Enlace"; }
            td:nth-of-type(4):before { content: "Liberación"; }
            td:nth-of-type(5):before { content: "Estado"; }
            td:nth-of-type(6):before { content: "Acciones"; }

        }
    </style> 
</head>
<body>
    <header >
        <h1 >⚖️ PROCASTIKILLER</h1>
        <h2>Listado de enlaces encarcelados</h2>
           
    </header>
    
   
    <table cellpadding="6">
        <thead>
           <tr>
                <th>id</th>
                <th>titulo</th>
                <th>link</th>
                <th>liberacion</th>
                <th>estado</th>

           </tr> 
        </thead>
        <tbody>
            <?php if (!empty($links)): ?>
                <?php foreach($links as $l):?>
                    <tr>                       
                        <td><?= htmlspecialchars($l["id"]) ?></td>
                        <td><?= htmlspecialchars($l["titulo"]) ?></td>
                        <td><?= htmlspecialchars($l["link"]) ?></td>
                        <td><?= htmlspecialchars($l["liberacion"]) ?></td>
                        <td><?= htmlspecialchars($l["estado"]) ?></td>

                        <td>
                            <a href="index.php?url=links/editarForm&id=<?= $l["id"] ?>">Editar</a>
                            <a href="index.php?url=links/eliminar&id=<?= $l["id"] ?>" 
                            onclick="return confirm('Eliminar enlace???')">Eliminar</a>

                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No hay links ingresados</td>
                </tr>

            <?php endif; ?>


        </tbody>


    </table> 
     <P><a href="index.php?url=links/crearForm">Capturar un nuevo enlace</a></P>

    
</body>
</html>