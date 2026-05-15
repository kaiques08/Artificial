<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Financeiro AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            color: white;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 10px;
            padding: 12px;
        }
        .form-control:focus {
            background: #fff;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.5);
        }
        .btn-login {
            background: #fff;
            color: #764ba2;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .brand-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        a { color: rgba(255,255,255,0.8); text-decoration: none; }
        a:hover { color: #fff; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="glass-card text-center">
        <div class="mb-4">
            <i class="fas fa-robot brand-icon"></i>
            <h3>Bem-vindo de volta!</h3>
            <p class="text-white-50">Acesse sua conta Financeiro AI</p>
        </div>

        <div id="alert-box" class="alert alert-danger d-none" role="alert"></div>

        <form id="loginForm">
            <input type="hidden" name="action" value="login">
            
            <div class="mb-3 text-start">
                <label class="form-label ps-2">Email</label>
                <div class="input-group">
                    <span class="input-group-text border-0 rounded-start-3"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control rounded-end-3" placeholder="seu@email.com" required>
                </div>
            </div>

            <div class="mb-4 text-start">
                <label class="form-label ps-2">Senha</label>
                <div class="input-group">
                    <span class="input-group-text border-0 rounded-start-3"><i class="fas fa-lock"></i></span>
                    <input type="password" name="senha" class="form-control rounded-end-3" placeholder="******" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100 mb-3">ENTRAR</button>
            
            <p class="mb-0">Não tem uma conta? <a href="register.php">Cadastre-se</a></p>
        </form>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('auth_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'index.php';
                } else {
                    const alertBox = document.getElementById('alert-box');
                    alertBox.textContent = data.message;
                    alertBox.classList.remove('d-none');
                }
            })
            .catch(error => console.error('Error:', error));
        });
    </script>
</body>
</html>