CREATE DATABASE IF NOT EXISTS research_webapp
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE research_webapp;

DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

-- password: password123
INSERT INTO users (name, email, password_hash) VALUES
('Research Student', 'student@example.com',
 '$2y$12$0bDCy8gTeDB1.daR/IWIo.5yC0cL6H2dsh6lAVElI9FaBEZlChvGW');

-- Additional safe seed account.
-- If the first demo hash is not accepted on your PHP version, run:
-- php -r "echo password_hash('password123', PASSWORD_DEFAULT), PHP_EOL;"
-- and replace the hash above.
