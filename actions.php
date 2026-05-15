<?php
require_once 'config.php';
require_once 'src/Transaction.php';
require_once 'src/AiAdvisor.php';
require_once 'src/User.php';

$userModel = new User($pdo);
if (!$userModel->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$transaction = new Transaction($pdo);
$ai = new AiAdvisor();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'add') {
    $descricao = $_POST['descricao'];
    $valor = $_POST['valor'];
    $tipo = $_POST['tipo'];
    $data = $_POST['data'];
    $categoria = $_POST['categoria'];

    // Se categoria estiver vazia ou "Auto", a IA decide
    if (empty($categoria) || $categoria == 'Auto') {
        $transactions = $transaction->getAll($user_id);
        $categoria = $ai->suggestCategory($descricao, $transactions);
    }

    $transaction->add($descricao, $valor, $tipo, $categoria, $data, $user_id);
    header('Location: index.php');
    exit;
}

if ($action == 'delete') {
    $id = $_GET['id'];
    $transaction->delete($id, $user_id);
    header('Location: index.php');
    exit;
}
?>