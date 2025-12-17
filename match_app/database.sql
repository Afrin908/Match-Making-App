-- MatchMaking App database
CREATE DATABASE IF NOT EXISTS matchmaking_app DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE matchmaking_app;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(200) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS profiles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  full_name VARCHAR(200),
  gender ENUM('Male','Female','Other') DEFAULT 'Other',
  age INT,
  city VARCHAR(150),
  bio TEXT,
  interests TEXT,
  preferred_gender ENUM('Any','Male','Female','Other') DEFAULT 'Any',
  min_age INT DEFAULT 18,
  max_age INT DEFAULT 80,
  photo VARCHAR(255),
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- sample users
INSERT INTO users (username, email, password) VALUES
('alice','alice@example.com', '$2y$10$examplehash1aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa'),
('bob','bob@example.com', '$2y$10$examplehash2bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb');

-- (we won't insert sample profiles with hashed passwords here; after import, register via UI or modify SQL)
