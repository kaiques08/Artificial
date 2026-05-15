<?php

class AiAdvisor {
    
    // Lista de palavras irrelevantes (Stop Words)
    private $stopWords = [
        'de', 'do', 'da', 'dos', 'das', 'em', 'no', 'na', 'nos', 'nas', 
        'para', 'com', 'um', 'uma', 'uns', 'umas', 'o', 'a', 'os', 'as', 
        'e', 'ou', 'que', 'ao', 'aos', 'por', 'pelo', 'pela'
    ];

    // Regras expandidas com pesos/frequência implícita (sem acentos)
    private $rules = [
        'Alimentação' => ['mercado', 'restaurante', 'ifood', 'pizza', 'lanche', 'padaria', 'almoco', 'jantar', 'comida', 'bebida', 'supermercado', 'acougue', 'hortifruti', 'bar', 'cafe'],
        'Transporte' => ['uber', '99', 'taxi', 'onibus', 'metro', 'gasolina', 'combustivel', 'estacionamento', 'pedagio', 'passagem', 'carro', 'moto', 'viagem'],
        'Lazer' => ['cinema', 'filme', 'jogo', 'netflix', 'spotify', 'bar', 'show', 'festa', 'ingresso', 'viagem', 'passeio', 'teatro', 'clube'],
        'Saúde' => ['farmacia', 'medico', 'dentista', 'remedio', 'consulta', 'exame', 'hospital', 'psicologo', 'terapia', 'academia', 'suplemento'],
        'Moradia' => ['aluguel', 'luz', 'agua', 'internet', 'condominio', 'gas', 'energia', 'casa', 'iptu', 'manutencao', 'reforma'],
        'Educação' => ['curso', 'livro', 'faculdade', 'escola', 'udemy', 'alura', 'material', 'mensalidade', 'apostila', 'caderno'],
        'Salário' => ['salario', 'pagamento', 'freela', 'projeto', 'venda', 'renda', 'bonus', 'adiantamento', 'restituicao', 'pix'],
        'Vestuário' => ['roupa', 'camisa', 'calca', 'tenis', 'sapato', 'vestido', 'loja', 'shopping', 'renner', 'ca', 'zara']
    ];

    /**
     * Limpa o texto, remove pontuação, acentuação simples e stop words.
     */
    private function tokenize($text) {
        $text = mb_strtolower($text, 'UTF-8');
        
        // Remove acentuação básica para simplificar
        $acentos = array('á'=>'a', 'à'=>'a', 'â'=>'a', 'ã'=>'a', 'é'=>'e', 'ê'=>'e', 'í'=>'i', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o', 'ú'=>'u', 'ç'=>'c');
        $text = strtr($text, $acentos);
        
        // Remove caracteres especiais
        $text = preg_replace('/[^a-z0-9\s]/', '', $text);
        
        $words = explode(' ', $text);
        
        $tokens = [];
        foreach ($words as $word) {
            $word = trim($word);
            if (!empty($word) && !in_array($word, $this->stopWords)) {
                $tokens[] = $word;
            }
        }
        
        return $tokens;
    }

    /**
     * Simula uma IA de NLP baseada em similaridade (Levenshtein) e Scoring
     */
    public function suggestCategory($description, $userTransactions = []) {
        $tokens = $this->tokenize($description);
        
        if (empty($tokens)) {
            return 'Outros';
        }

        $scores = [];
        foreach ($this->rules as $category => $keywords) {
            $scores[$category] = 0;
            
            foreach ($tokens as $token) {
                foreach ($keywords as $keyword) {
                    // Match exato ou substring
                    if ($token === $keyword || strpos($token, $keyword) !== false || strpos($keyword, $token) !== false) {
                        $scores[$category] += 2.0;
                    } else {
                        // Tolerância a erros de digitação (typos)
                        // Ex: "mecado" (6) vs "mercado" (7) -> levenshtein = 1
                        $dist = levenshtein($token, $keyword);
                        $maxLen = max(strlen($token), strlen($keyword));
                        
                        if ($maxLen > 3) { // Não tenta corrigir palavras muito curtas
                            $similarity = 1 - ($dist / $maxLen);
                            
                            // Se a similaridade for maior que 80%, considera um match
                            if ($similarity >= 0.8) {
                                $scores[$category] += $similarity * 1.5; // Peso um pouco menor que match exato
                            }
                        }
                    }
                }
            }
        }

        // 2. Machine Learning: Aprender com o histórico do usuário (Frequência / Naive Bayes Simplificado)
        if (!empty($userTransactions)) {
            $categoryTokenCounts = [];
            
            // Constrói mapa de frequência
            foreach ($userTransactions as $t) {
                $cat = $t['categoria'];
                if (empty($cat)) continue;
                
                $descTokens = $this->tokenize($t['descricao']);
                
                if (!isset($categoryTokenCounts[$cat])) {
                    $categoryTokenCounts[$cat] = [];
                }
                
                foreach ($descTokens as $dt) {
                    if (!isset($categoryTokenCounts[$cat][$dt])) {
                        $categoryTokenCounts[$cat][$dt] = 0;
                    }
                    $categoryTokenCounts[$cat][$dt]++;
                }
            }

            // Aplica os pesos baseados no histórico
            foreach ($tokens as $token) {
                foreach ($categoryTokenCounts as $cat => $tokenCounts) {
                    if (isset($tokenCounts[$token])) {
                        // Para cada vez que o usuário usou essa palavra nessa categoria no passado,
                        // aumentamos a probabilidade/score dela ser a categoria correta
                        if (!isset($scores[$cat])) {
                            $scores[$cat] = 0;
                        }
                        // Peso de aprendizado dinâmico (1.5 por ocorrência passada)
                        $scores[$cat] += ($tokenCounts[$token] * 1.5);
                    }
                }
            }
        }

        // Ordena por maior score
        arsort($scores);
        reset($scores);
        
        $bestCategory = key($scores);
        $bestScore = current($scores);
        
        // Se a pontuação for muito baixa, não teve certeza
        if ($bestScore >= 0.8) {
            return $bestCategory;
        }

        return 'Outros';
    }

    /**
     * Gera insights financeiros avançados baseados nos dados.
     * $balanceData: ['receita', 'despesa', 'saldo']
     * $transactions: Array de transações
     */
    public function generateInsights($balanceData, $transactions) {
        $receita = $balanceData['receita'];
        $despesa = $balanceData['despesa'];
        $saldo = $balanceData['saldo'];
        
        $insights = [];

        // Calcula gastos por categoria
        $gastosPorCategoria = [];
        $totalDespesasConsideradas = 0;
        
        foreach ($transactions as $t) {
            if ($t['tipo'] == 'despesa') {
                $cat = $t['categoria'] ?: 'Outros';
                if (!isset($gastosPorCategoria[$cat])) {
                    $gastosPorCategoria[$cat] = 0;
                }
                $gastosPorCategoria[$cat] += $t['valor'];
                $totalDespesasConsideradas += $t['valor'];
            }
        }

        // Ordena as categorias que mais gastou
        arsort($gastosPorCategoria);

        // Insight 1: Saúde Financeira Básica e Margem de Poupança
        if ($receita > 0) {
            $taxaPoupanca = ($saldo / $receita) * 100;
            if ($taxaPoupanca < 0) {
                $insights[] = [
                    'tipo' => 'danger',
                    'msg' => '⚠️ Alerta Crítico: Você está gastando mais do que ganha. É necessário reduzir despesas imediatamente para não entrar em dívidas.'
                ];
            } elseif ($taxaPoupanca < 15) {
                $insights[] = [
                    'tipo' => 'warning',
                    'msg' => '⚠️ Cuidado: Sua taxa de poupança está em ' . number_format($taxaPoupanca, 1, ',', '.') . '%. O ideal é poupar pelo menos 20% da sua renda para construir uma reserva de emergência.'
                ];
            } else {
                $insights[] = [
                    'tipo' => 'success',
                    'msg' => '✅ Excelente! Você está poupando ' . number_format($taxaPoupanca, 1, ',', '.') . '% da sua renda. Considere investir esse valor excedente.'
                ];
            }
        } else if ($despesa > 0 && $receita == 0) {
             $insights[] = [
                'tipo' => 'danger',
                'msg' => '⚠️ Você tem despesas registradas, mas nenhuma receita. Cuidado com o acúmulo de dívidas.'
            ];
        }

        // Insight 2: Análise da Maior Despesa
        if (!empty($gastosPorCategoria) && $receita > 0) {
            reset($gastosPorCategoria);
            $maiorCategoria = key($gastosPorCategoria);
            $maiorGasto = current($gastosPorCategoria);
            
            $porcentagemDaRenda = ($maiorGasto / $receita) * 100;
            
            if ($porcentagemDaRenda > 30) {
                $insights[] = [
                    'tipo' => 'warning',
                    'msg' => "💡 Dica: A categoria '$maiorCategoria' está consumindo " . number_format($porcentagemDaRenda, 1, ',', '.') . "% da sua renda. Reveja esses gastos para otimizar seu orçamento."
                ];
            } else if ($maiorCategoria === 'Lazer' || $maiorCategoria === 'Vestuário') {
                $insights[] = [
                    'tipo' => 'info',
                    'msg' => "💡 Observação: Sua maior despesa atual é com '$maiorCategoria'. Lembre-se que gastos não-essenciais devem ser os primeiros a serem cortados se precisar economizar."
                ];
            }
        }

        // Insight 3: Proporção de Regra 50-30-20 (Aproximada)
        $essenciais = ['Moradia', 'Alimentação', 'Saúde', 'Transporte', 'Educação'];
        $naoEssenciais = ['Lazer', 'Vestuário', 'Outros'];
        
        $gastoEssencial = 0;
        $gastoNaoEssencial = 0;

        foreach ($gastosPorCategoria as $cat => $valor) {
            if (in_array($cat, $essenciais)) {
                $gastoEssencial += $valor;
            } else {
                $gastoNaoEssencial += $valor;
            }
        }

        if ($receita > 0) {
            $percEssencial = ($gastoEssencial / $receita) * 100;
            $percNaoEssencial = ($gastoNaoEssencial / $receita) * 100;
            
            if ($percEssencial > 60) {
                 $insights[] = [
                    'tipo' => 'warning',
                    'msg' => "💡 Custo Fixo Alto: " . number_format($percEssencial, 1, ',', '.') . "% da sua renda vai para gastos essenciais (Moradia, Alimentação, etc). O ideal seria manter próximo de 50%."
                ];
            }
            if ($percNaoEssencial > 30) {
                 $insights[] = [
                    'tipo' => 'warning',
                    'msg' => "💡 Cuidado com supérfluos: Seus gastos não-essenciais chegaram a " . number_format($percNaoEssencial, 1, ',', '.') . "% da sua receita. O ideal é no máximo 30%."
                ];
            }
        }

        // Se não houver dados suficientes
        if (empty($insights)) {
            $insights[] = [
                'tipo' => 'info',
                'msg' => '🤖 A IA está analisando seus dados. Continue registrando mais receitas e despesas para obter análises detalhadas do seu perfil de gastos.'
            ];
        }

        return $insights;
    }
}
?>