<?php

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function register($nome, $email, $senha) {
        // Verificar se email já existe
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email já cadastrado.'];
        }

        // Hash da senha
        $hash = password_hash($senha, PASSWORD_DEFAULT);

        // Inserir usuário
        $stmt = $this->pdo->prepare("INSERT INTO users (nome, email, senha) VALUES (?, ?, ?)");
        if ($stmt->execute([$nome, $email, $hash])) {
            return ['success' => true, 'message' => 'Usuário cadastrado com sucesso!'];
        } else {
            return ['success' => false, 'message' => 'Erro ao cadastrar usuário.'];
        }
    }

    public function login($email, $senha) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($senha, $user['senha'])) {
            // Iniciar sessão
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            return ['success' => true, 'message' => 'Login realizado com sucesso!'];
        } else {
            return ['success' => false, 'message' => 'Email ou senha incorretos.'];
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
    }

    public function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }
}
?>