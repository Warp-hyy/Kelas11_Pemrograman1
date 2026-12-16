-- Tabel users untuk sistem autentikasi
-- Tambahkan ke database academy

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- User demo untuk testing (password: demo123)
INSERT INTO `users` (`username`, `email`, `password`, `full_name`) VALUES
('admin', 'admin@academy.test', '$2y$10$YJZqwF7bN8P3h3nxGxJYk.p0qxVPU9j1E5kqOxYJ3V8rvN5zHxD/W', 'Administrator'),
('gani', 'gani@academy.test', '$2y$10$YJZqwF7bN8P3h3nxGxJYk.p0qxVPU9j1E5kqOxYJ3V8rvN5zHxD/W', 'Rahmatan Gani');
