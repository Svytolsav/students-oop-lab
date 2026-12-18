USE students_db;

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    UNIQUE KEY uq_user_course (user_id, course_id),
    INDEX idx_enroll_course (course_id),
    CONSTRAINT fk_enroll_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_enroll_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO courses (title, description, price) VALUES
('Основы PHP', 'Введение в серверную разработку', 1500.00),
('MySQL для разработчика', 'Проектирование и запросы к БД', 1200.00),
('Архитектура MVC', 'Разделение приложения на слои', 1800.00);

INSERT INTO enrollments (user_id, course_id, status)
SELECT u.id, c.id, 'active'
FROM users u, courses c
WHERE (u.email = 'ivan@mail.ru' AND c.title = 'Основы PHP')
   OR (u.email = 'anna@mail.ru' AND c.title = 'MySQL для разработчика');