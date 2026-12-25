CREATE DATABASE IF NOT EXISTS restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant;

CREATE TABLE IF NOT EXISTS mailingList (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    firstName    VARCHAR(50)  NOT NULL,
    lastName     VARCHAR(50)  NOT NULL,
    phoneNumber  VARCHAR(20)  NOT NULL,
    emailAddress VARCHAR(100) NOT NULL UNIQUE,
    userName     VARCHAR(30)  NOT NULL UNIQUE,
    referrer     VARCHAR(20)  NOT NULL,
    createdAt    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS adminusers (
    AdminID      INT AUTO_INCREMENT PRIMARY KEY,
    Username     VARCHAR(30)  NOT NULL UNIQUE,
    PasswordHash VARCHAR(255) NOT NULL,
    AdminLevel   TINYINT      NOT NULL DEFAULT 1,
    LastLogin    DATETIME     NULL
);

-- Demo account: admin / bistro2026  (change it before deploying anywhere public)
INSERT IGNORE INTO adminusers (Username, PasswordHash, AdminLevel)
VALUES ('admin', '$2y$10$j.r3KQUvYUUYpPvkJinRkeFqnHA6mlRqPRLZ7CtzwL0aYkzcSk2a6', 1);
