<?php
session_start();
$_SESSION['user_id'] = 1;

// Mocar o AiAdvisor
require_once 'src/AiAdvisor.php';

$ai = new AiAdvisor();
$sugestao = $ai->suggestCategory('mercado livre');
echo $sugestao;
?>
