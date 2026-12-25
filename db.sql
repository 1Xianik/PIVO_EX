CREATE DATABASE PIVO_PIVO CHARACTER SET utf8 COLLATE utf8_general_ci;
USE PIVO_PIVO;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(50) COLLATE utf8_bin NOT NULL,
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author_id INT NOT NULL,
    user_id INT NOT NULL,
    FOREIGN KEY (author_id) REFERENCES authors(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT INTO roles (id, name) VALUES (1, 'admin'), (2, 'user123');
INSERT INTO users (id, login, password, role_id) VALUES (1, 'admin', 'admin123', 1);
INSERT INTO authors (id, name) VALUES (1, 'Пушкин А.С.'), (2, 'Толстой Л.Н.'), (3, 'Чехов А.П.');
INSERT INTO books (title, author_id, user_id) VALUES ('Капитанская дочка', 1, 1), ('Война и мир', 2, 1);