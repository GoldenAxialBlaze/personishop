-- Creating users table
CREATE TABLE IF NOT EXISTS users(
	id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NULL,
    last_name VARCHAR(100) NULL,
    email VARCHAR(100) NULL,
    password VARCHAR(255) NULL,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Creating Index for email column
CREATE INDEX idx_users_email ON users(email);