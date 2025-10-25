-- Creating products table
CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NULL,
    product_category_id BIGINT UNSIGNED NULL,
    user_id BIGINT UNSIGNED NULL,
    sku VARCHAR(100) NULL,
    description TEXT NULL,
    brand VARCHAR(150) NULL,
    purchase_price DECIMAL(10 , 2 ) DEFAULT 0.00,
    stock_quantity INT DEFAULT 0,
    unit VARCHAR(100) NULL,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (product_category_id)
        REFERENCES product_categories (id),
    FOREIGN KEY (user_id)
        REFERENCES users (id)
);