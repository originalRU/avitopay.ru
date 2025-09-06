<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
    
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['success' => false, 'error' => 'Все поля обязательны']);
    } else {
        echo json_encode(['success' => true, 'message' => 'Сообщение отправлено']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Недопустимый метод запроса']);
}
?>