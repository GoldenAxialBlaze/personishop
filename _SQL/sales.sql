-- Creating sales table
CREATE TABLE IF NOT EXISTS sales (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NULL,
    user_id BIGINT UNSIGNED NULL,
    sold_price DECIMAL(10 , 2 ) DEFAULT 0.00,
    quantity INT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (product_id)
        REFERENCES products (id),
    FOREIGN KEY (user_id)
        REFERENCES users (id)
);