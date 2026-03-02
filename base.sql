CREATE DATABASE rust_news;

USE rust_news;

CREATE TABLE likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    like_count INT DEFAULT 0
);
