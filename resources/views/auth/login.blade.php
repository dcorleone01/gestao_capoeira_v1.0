<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capoeirando! - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/app.css?v={{ time() }}">
</head>
<body class="login-body"> <div class="login-container">
        <div class="login-card">
            <h1>Capoeirando!</h1>
            <p>Entre com suas credenciais para acessar o sistema.</p>

            @if ($errors->any())
                <div class="error-box">
                    <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">E-mail (Login)</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="seu@email.com" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom: 28px;">
                    <label for="password">Senha de Acesso</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Digite sua senha" required>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i> Entrar no Sistema
                </button>
            </form>
        </div>
    </div>

</body>
</html>