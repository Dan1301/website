<?php
header('Content-Type: application/json');

// Параметры для подключения к базе данных
$servername = "localhost"; // ваш сервер базы данных
$username = "username"; // ваше имя пользователя для подключения к базе данных
$password = "password"; // ваш пароль
$dbname = "rust_news"; // имя вашей базы данных

$conn = new mysqli($servername, $username, $password, $dbname);

// Проверяем соединение
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Получаем article_id из запроса
$article_id = isset($_POST['article_id']) ? intval($_POST['article_id']) : 0;

if ($article_id > 0) {
    // Обновляем количество лайков
    $sql = "INSERT INTO likes (article_id, like_count) VALUES ($article_id, 1)
            ON DUPLICATE KEY UPDATE like_count = like_count + 1";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid article ID']);
}

$conn->close();
?>
