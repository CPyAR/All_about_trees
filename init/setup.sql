--  Users table
CREATE TABLE users (
                       id INT AUTO_INCREMENT PRIMARY KEY,
                       username VARCHAR(50) NOT NULL UNIQUE,
                       email VARCHAR(100) NOT NULL UNIQUE,
                       password_hash VARCHAR(255) NOT NULL,
                       role ENUM('admin', 'player') DEFAULT 'player',
                       points INT DEFAULT 0, -- Direct points for quick leaderboard access
                       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Statistics table (Links to Users)
CREATE TABLE user_stats (
                            user_id INT PRIMARY KEY,
                            experience_points INT DEFAULT 0,
                            current_level INT DEFAULT 1,
                            last_login DATETIME,
                            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


INSERT INTO users (username, email, password_hash, role, points) VALUES
                                                                     ('root_admin', 'admin@maat.com', '$2y$10$place_holder_hash', 'admin', 999),
                                                                     ('test_player', 'test@maat.com', '$2y$10$place_holder_hash', 'player', 10);


INSERT INTO user_stats (user_id, experience_points, current_level) VALUES
                                                                       (1, 9999, 100),
                                                                       (2, 10, 1);