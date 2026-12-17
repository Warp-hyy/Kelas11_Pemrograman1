<?php
// Setup database SQLite3
$db = new PDO('sqlite:database.db');

// Create users table
$db->exec("
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
)
");

// Insert default user
try {
    $db->exec("INSERT INTO users (username, email, password, full_name) 
              VALUES ('admin', 'admin@test.com', '" . password_hash('demo123', PASSWORD_DEFAULT) . "', 'Admin User')");
    echo "Database initialized. User admin/demo123 created.";
} catch (Exception $e) {
    echo "User already exists or error: " . $e->getMessage();
}
?>