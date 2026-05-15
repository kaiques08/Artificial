<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Financeiro AI</title>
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
        .btn-register {
            background: #fff;
            color: #764ba2;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-register:hover {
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
            <i class="fas fa-user-plus brand-icon"></i>
            <h3>Crie sua conta</h3>
            <p class="text-white-50">Comece a controlar suas finanças hoje</p>
        </div>

        <div id="alert-box" class="alert d-none" role="alert"></div>

        <form id="registerForm">
            <input type="hidden" name="action" value="register">
            
            <div class="mb-3 text-start">
                <label class="form-label ps-2">Nome</label>
                <div class="input-group">
                    <span class="input-group-text border-0 rounded-start-3"><i class="fas fa-user"></i></span>
                    <input type="text" name="nome" class="form-control rounded-end-3" placeholder="Seu nome" required>
                </div>
            </div>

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

            <button type="submit" class="btn btn-register w-100 mb-3">CADASTRAR</button>
            
            <p class="mb-0">Já tem uma conta? <a href="login.php">Faça login</a></p>
        </form>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('auth_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const alertBox = document.getElementById('alert-box');
                alertBox.textContent = data.message;
                alertBox.classList.remove('d-none', 'alert-danger', 'alert-success');
                
                if (data.success) {
                    alertBox.classList.add('alert-success');
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                } else {
                    alertBox.classList.add('alert-danger');
                }
            })
            .catch(error => console.error('Error:', error));
        });
    </script>
</body>
</html>