<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
    <title>Acesso ao Sistema - MAAS e BRT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="container">
        <header>
            <div class="logo-wrapper">
                <div class="logo-maas">
                    <img class="logo-img-maas" src="{{ asset('images/logo-maas.png') }}" alt="Maas Logo">
                </div>
                <div class="Linha"></div>
                <div class="logo-brt">
                    <img class="logo-img-brt" src="{{ asset('images/logo-brt.png') }}" alt="Brt Logo">
                </div>
            </div>
            <div class="header-text">
                <h1>Entrada de Usuários</h1>
                <p>Maas – BRT</p>
            </div>
        </header>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf <div class="card">
                <div class="card-title">Gerenciamento de Acessos</div>
                
                @if($errors->any())
                    <div style="color: #ef4444; text-align: center; margin-bottom: 15px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="row">
                    <div class="col">
                        <label><span class="required">*</span> Email ou Usuário</label>
                        <div class="input-group">
                            <input type="text" name="email" id="txtEmail" placeholder="Informe seu Email" required>
                            <span class="icon-passive"><i class="fas fa-envelope"></i></span>
                        </div>

                        <label><span class="required">*</span> Senha </label>
                        <div class="input-group">
                            <input type="password" name="password" id="txtSenha" placeholder="Informe sua Senha" required>
                            <span class="icon-passive"><i class="fas fa-key"></i></span>
                        </div>
                        <div class="btn-submit-container">
                            <button type="submit" id="btnEntrar" class="btn-submit"> Entrar ✔️</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <footer>
        <span>Versão 1.00-PHP | BI MAAS</span>
    </footer>
</body>
</html>