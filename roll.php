<?php
session_start();
header('Content-Type: application/json');

// Początkowa pula żetonów i mechanizm resetu
if (!isset($_SESSION['balance']) || isset($_GET['reset'])) {
    $_SESSION['balance'] = 100;
    if (isset($_GET['reset'])) {
        echo json_encode(['success' => true, 'newBalance' => 100]);
        exit;
    }
}

// Odbieranie danych
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['bet']) && isset($data['guess'])) {
    $bet = (int)$data['bet'];
    $guess = (string)$data['guess'];

    // Mnożniki (premium look)
    $options = [
        '2' => 20, '3-4' => 5, '5-9' => 1.5, '10' => 8, '11' => 12, '12' => 20
    ];

    if ($bet <= 0 || $bet > $_SESSION['balance']) {
        echo json_encode(['error' => 'Brak środków! Zresetuj saldo.']);
        exit;
    }
    if (!array_key_exists($guess, $options)) {
        echo json_encode(['error' => 'Nieprawidłowy wynik.']);
        exit;
    }

    // Pobranie stawki
    $_SESSION['balance'] -= $bet;

    // Rzut
    $dice1 = rand(1, 6);
    $dice2 = rand(1, 6);
    $total = $dice1 + $dice2;

    $winAmount = 0;
    $isWin = false;

    // Logika wygranej
    if     ($guess === '2' && $total == 2) { $isWin = true; }
    elseif ($guess === '3-4' && $total >= 3 && $total <= 4) { $isWin = true; }
    elseif ($guess === '5-9' && $total >= 5 && $total <= 9) { $isWin = true; }
    elseif ($guess === '10' && $total == 10) { $isWin = true; }
    elseif ($guess === '11' && $total == 11) { $isWin = true; }
    elseif ($guess === '12' && $total == 12) { $isWin = true; }

    if ($isWin) {
        $winAmount = floor($bet * $options[$guess]);
        $_SESSION['balance'] += $winAmount;
    }

    // Zwrócenie wyniku
    echo json_encode([
        'success' => true,
        'dice1' => $dice1,
        'dice2' => $dice2,
        'total' => $total,
        'isWin' => $isWin,
        'winAmount' => $winAmount,
        'newBalance' => $_SESSION['balance']
    ]);
} else {
    echo json_encode(['error' => 'Brak danych.']);
}
?>