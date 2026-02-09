<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Captura de Enlaces</title>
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
            --link: #0066cc;
            --link-hover: #003366;
            --accent: #6c757d;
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
            padding: 20px 15px;
            min-height: 100vh;
        }

        div {
            max-width: 580px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        h1 {
            font-size: 2.6rem;
            margin-bottom: 0.5rem;
            color: var(--text-main);
        }

        header p {
            font-size: 1.15rem;
            color: var(--text-light);
            opacity: 0.9;
        }

        section {
            background: var(--bg-main);
            padding: 2rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }

        h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--text-main);
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1.1rem;
        }

        input[type="text"],
        input[type="url"],
        select {
            padding: 12px 14px;
            font-size: 1rem;
            border: 1px solid var(--input-border);
            border-radius: 6px;
            background: var(--input-bg);
            color: var(--input-text);
            width: 100%;
        }

        input[type="text"]::placeholder,
        input[type="url"]::placeholder {
            color: var(--text-light);
            opacity: 0.6;
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%238b949e' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 12px;
            padding-right: 36px;
        }

        button {
            padding: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            background: #238636;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.15s ease;
            margin-top: 0.8rem;
        }

        button:hover {
            background: #2ea043;
        }

        button:active {
            background: #1f6e3a;
        }

        @media (max-width: 500px) {
            section {
                padding: 1.5rem;
            }
            
            h1 {
                font-size: 2.2rem;
            }
            
            button {
                padding: 13px;
            }
        }
    </style>
</head>
<body>
     <div >
        <header >
            <h1 >⚖️ Procastikiller</h1>
            <p >Encarcela tus enlaces y léelos solo cuando cumplan su condena.</p>
        </header>

        <section >
            <h2 >Capturar Nuevo Enlace</h2>
            <form action="index.php?url=links/crear" method="POST" >
                <input type="text" name="titulo" placeholder="Título" required>
                <input type="url" name="link" placeholder="https://ejemplo.com" required>
                <select name="liberacion">
                    <option value="1" name="liberacion">1 Minuto (Prueba)</option>
                    <option value="60" name="liberacion">1 Hora</option>
                    <option value="1440" name="liberacion">24 Horas</option>
                </select>
                <button type="submit">
                    ENVIAR A LA CÁRCEL
                </button>
            </form>
        </section>

        <p><a href="index.php?url=links/listar">Regresar</a></p>

    </div>  
    
</body>
</html>