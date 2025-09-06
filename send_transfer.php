<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transfer_type = filter_input(INPUT_POST, 'transfer_type', FILTER_SANITIZE_STRING);
    $recipient = filter_input(INPUT_POST, 'recipient', FILTER_SANITIZE_STRING);
    $amount = filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_INT);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
    
    if (empty($transfer_type) || empty($recipient) || empty($amount)) {
        echo json_encode(['success' => false, 'error' => 'Все поля обязательны']);
    } else {
        echo json_encode(['success' => true, 'message' => 'Перевод успешно отправлен']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Недопустимый метод запроса']);
}
?>