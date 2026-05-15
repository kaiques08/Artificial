<?php

class Transaction {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function add($descricao, $valor, $tipo, $categoria, $data, $user_id) {
        $sql = "INSERT INTO transacoes (descricao, valor, tipo, categoria, data_transacao, user_id) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$descricao, $valor, $tipo, $categoria, $data, $user_id]);
    }

    public function getAll($user_id) {
        $sql = "SELECT * FROM transacoes WHERE user_id = ? ORDER BY data_transacao DESC, id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getBalance($user_id) {
        $sql = "SELECT 
                    SUM(CASE WHEN tipo = 'receita' THEN valor ELSE 0 END) as total_receita,
                    SUM(CASE WHEN tipo = 'despesa' THEN valor ELSE 0 END) as total_despesa
                FROM transacoes
                WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $result = $stmt->fetch();
        
        $receita = $result['total_receita'] ?? 0;
        $despesa = $result['total_despesa'] ?? 0;
        
        return [
            'receita' => $receita,
            'despesa' => $despesa,
            'saldo' => $receita - $despesa
        ];
    }
    
    public function delete($id, $user_id) {
        $sql = "DELETE FROM transacoes WHERE id = ? AND user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id, $user_id]);
    }
}
?>