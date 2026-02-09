<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar links</title>
    <style>
        :root {
            --bg-body: #f8f9fa;
            --bg-main: #ffffff;
            --text-main: #222222;
            --text-light: #555555;
            --border: #cccccc;
            --input-bg: #ffffff;
            --input-border: #ced4da;
            --input-text: #212529;
            --th-bg: #e9ecef;
            --link: #0066cc;
            --link-hover: #003366;
            --accent: #6c757d;
            --btn-bg: #238636;
            --btn-hover: #2ea043;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg-body: #0f1117;
                --bg-main: #161b22;
                --text-main: #e6edf3;
                --text-light: #8b949e;
                --border: #30363d;
                --input-bg: #0d1117;
                --input-border: #30363d;
                --input-text: #c9d1d9;
                --th-bg: #21262d;
                --link: #58a6ff;
                --link-hover: #79c0ff;
                --accent: #8b949e;
                --btn-bg: #238636;
                --btn-hover: #2ea043;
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
            padding: 20px 15px;
            min-height: 100vh;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
            color: var(--text-main);
        }

        h2 {
            font-size: 1.5rem;
            margin: 1.5rem 0 1rem;
            color: var(--text-main);
        }

        p {
            margin: 1rem 0;
            color: var(--text-light);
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

        form {
            max-width: 580px;
            margin: 0 auto 2rem;
            background: var(--bg-main);
            padding: 2rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-main);
        }

        input[type="text"],
        input[type="url"],
        input[type="hidden"] + input {
            width: 100%;
            padding: 12px 14px;
            font-size: 1rem;
            border: 1px solid var(--input-border);
            border-radius: 6px;
            background: var(--input-bg);
            color: var(--input-text);
            margin-bottom: 1.2rem;
        }

        input::placeholder {
            color: var(--text-light);
            opacity: 0.6;
        }

        button {
            width: 100%;
            padding: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            background: var(--btn-bg);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.15s ease;
            margin-top: 1rem;
        }

        button:hover {
            background: var(--btn-hover);
        }

        button:active {
            background: #1f6e3a;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 1100px;
            margin: 0 auto 2rem;
            background: var(--bg-main);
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
            background: var(--th-bg);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.4px;
        }

        td {
            color: var(--text-light);
        }

        tr:hover {
            background: rgba(100, 150, 255, 0.07);
        }

        .center-container {
            max-width: 900px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        section {
            background: var(--bg-main);
            padding: 2rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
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

        @media (max-width: 500px) {
            form, section {
                padding: 1.5rem;
            }

            h1 {
                font-size: 2.1rem;
            }
        }
    </style>
</head>
<body>
    <h1>Editar Enlaces</h1>
    <?php if (!$links): ?>
        <p>No existe el enlace</p>
        <p><a href="index.php?url=links/listar">Regresar</a></p>
    <?php else: ?>
        <form action="index.php?url=links/actualizar" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($links["id"]) ?>" >

            <label >$Titulo :</label> <br>
            <input type="text" name="titulo"  value="<?php htmlspecialchars($links["titulo"]) ?>" required><br><br>

            <label >url:</label> <br>
            <input type="url" name="link"  value="<?php htmlspecialchars($links["link"]) ?>" required> <br><br>


            <label >Tiempo de liberacion:</label> <br>
            <select name="liberacion"  value="<?php htmlspecialchars($links["liberacion"]) ?>" required>
                    <option value="1" name="liberacion">1 Minuto (Prueba)</option>
                    <option value="60" name="liberacion">1 Hora</option>
                    <option value="1440" name="liberacion">24 Horas</option>
                </select>

        

        <button type="submit">ACTUALIZAR</button>
        </form>
        <p><a href="index.php?url=links/listar">Regresar</a></p>
    <?php endif; ?>
</body>
</html>