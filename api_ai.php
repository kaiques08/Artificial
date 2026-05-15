<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once 'src/AiAdvisor.php';
require_once 'config.php';
require_once 'src/Transaction.php';

$data = json_decode(file_get_contents('php://input'), true);
$descricao = $data['descricao'] ?? '';

$user_id = $_SESSION['user_id'];
$transactionModel = new Transaction($pdo);
$transactions = $transactionModel->getAll($user_id);

$ai = new AiAdvisor();
$sugestao = $ai->suggestCategory($descricao, $transactions);

echo json_encode(['categoria' => $sugestao]);
?>