CREATE DATABASE user_system;
USE user_system;

CREATE TABLE accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100),
    email VARCHAR(120) UNIQUE,
    passkey VARCHAR(255)
);

INSERT INTO accounts (fullname, email, passkey)
VALUES ('Gopi Chand', 'gopi@mail.com', '$2y$10$YprICMKKQ9vdOYZACbDs8u1bL19g42Q6GJr2Ov2mncpblFfx7F9QG');
