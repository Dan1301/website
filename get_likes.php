<?php
header('Content-Type: application/json');

// Параметры для подключения к базе данных
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "rust_news";

$conn = new mysqli($servername, $username, $password, $dbname);

// Проверяем соединение
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Получаем article_id из запроса
$article_id = isset($_GET['article_id']) ? intval($_GET['article_id']) : 0;

if ($article_id > 0) {
    $sql = "SELECT like_count FROM likes WHERE article_id = $article_id";
    $result = $conn->query($sql);

    if ($result->num_rows
