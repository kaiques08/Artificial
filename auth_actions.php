<?php
require_once 'config.php';
require_once 'src/User.php';

header('Content-Type: application/json');

$userModel = new User($pdo);
$action = $_POST['action'] ?? '';

if ($action === 'register') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha)) {
        echo json_encode(['success' => false, 'message' => 'Preencha todos os campos.']);
        exit;
    }

    $result = $userModel->register($nome, $email, $senha);
    echo json_encode($result);
    exit;
}

if ($action === 'login') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        echo json_encode(['success' => false, 'message' => 'Preencha todos os campos.']);
        exit;
    }

    $result = $userModel->login($email, $senha);
    echo json_encode($result);
    exit;
}

if ($action === 'logout') {
    $userModel->logout();
    header('Location: login.php');
    exit;
}
?>