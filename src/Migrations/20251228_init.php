<?php
require_once __DIR__ . '/../Database.php';

try {
    $db = Database::connection();

    // 1️⃣ Tabla users
    $sqlUsers = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        token VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;
    ";
    $db->exec($sqlUsers);
    echo "Tabla 'users' creada!\n";

    // 2️⃣ Tabla tasks
    $sqlTasks = "
    CREATE TABLE IF NOT EXISTS tasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        status ENUM('pending','in_progress','done') DEFAULT 'pending',
        due_date DATETIME,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;
    ";
    $db->exec($sqlTasks);
    echo "Tabla 'tasks' creada!\n";

    // 3️⃣ Tabla task_audits
    $sqlAudits = "
    CREATE TABLE IF NOT EXISTS task_audits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        task_id INT NOT NULL,
        old_status ENUM('pending','in_progress','done') NOT NULL,
        new_status ENUM('pending','in_progress','done') NOT NULL,
        changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;
    ";
    $db->exec($sqlAudits);
    echo "Tabla 'task_audits' creada!\n";

    echo "Migración completada con éxito ✅\n";

} catch (PDOException $e) {
    echo "Error en migración: " . $e->getMessage() . "\n";
}
