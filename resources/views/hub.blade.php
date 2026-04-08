<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GICA - Painel de Testes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #183B48; font-family: 'Segoe UI', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .container { max-width: 900px; width: 100%; text-align: center; padding: 20px; }
        h1 { color: white; margin-bottom: 10px; }
        p { color: #cbd5e1; margin-bottom: 40px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .card { background: white; text-decoration: none; padding: 30px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; transition: 0.3s; border-bottom: 6px solid #cbd5e1; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .card i { font-size: 40px; margin-bottom: 15px; color: #183B48; }
        .card h2 { margin: 0; color: #1f2937; font-size: 1.2rem; }
        .card.brt { border-color: #ef4444; }
        .card.ss { border-color: #f97316; }
        .card.os { border-color: #16a34a; }
    </style>
</head>
<body>
    <div class="container">
        <h1>GICA - Homologação</h1>
        <p>Selecione o formulário para validar as funções</p>

        <div class="grid">
            <a href="{{ route('ocorrencia.index') }}" class="card brt">
                <i class="fas fa-exclamation-circle"></i>
                <h2>Ocorrências</h2>
            </a>

            <a href="{{ route('ss.index') }}" class="card ss">
                <i class="fas fa-file-alt"></i>
                <h2>Solicitação de Serviço</h2>
            </a>

            <a href="{{ route('os.index') }}" class="card os">
                <i class="fas fa-tools"></i>
                <h2>Ordem de Serviço</h2>
            </a>
        </div>
    </div>
</body>
</html>