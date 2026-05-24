create database ql_electronic;
use ql_electronic;
-- tạo bảng

CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    role VARCHAR(30)
);

CREATE TABLE categories (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100)
);

CREATE TABLE products (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(200),
    brand VARCHAR(100),
    description TEXT,
    price DOUBLE,
    image_url VARCHAR(255),
    status VARCHAR(30),
    category_id BIGINT,
    FOREIGN KEY (category_id)
    REFERENCES categories(id)
);

CREATE TABLE inventories (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    quantity INT,
    stock_alert INT,
    product_id BIGINT,
    FOREIGN KEY (product_id)
    REFERENCES products(id)
);

CREATE TABLE carts (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    FOREIGN KEY (user_id)
    REFERENCES users(id)
);

CREATE TABLE cart_items (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    quantity INT,
    subtotal DOUBLE,
    cart_id BIGINT,
    product_id BIGINT,
    FOREIGN KEY (cart_id)
    REFERENCES carts(id),
    FOREIGN KEY (product_id)
    REFERENCES products(id)
);

CREATE TABLE orders (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    order_date DATETIME,
    total_price DOUBLE,
    status VARCHAR(30),
    user_id BIGINT,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
);

CREATE TABLE order_items (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    quantity INT,
    subtotal DOUBLE,
    order_id BIGINT,
    product_id BIGINT,
    FOREIGN KEY (order_id)
    REFERENCES orders(id),

    FOREIGN KEY (product_id)
    REFERENCES products(id)
);

CREATE TABLE reviews (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    rating INT,
    comment TEXT,
    user_id BIGINT,
    product_id BIGINT,

    FOREIGN KEY (user_id)
    REFERENCES users(id),
    FOREIGN KEY (product_id)
    REFERENCES products(id)
);

INSERT INTO users(username,email,password,role) VALUES
('admin','admin@gmail.com','123456','admin'),
('thinh','thinh@gmail.com','123456','customer');

INSERT INTO categories(category_name)
VALUES
('Laptop'),
('Mouse'),
('Keyboard'),
('Headphone');


INSERT INTO products(product_name, brand, description, price,
    image_url, status, category_id)
VALUES
('ASUS ROG STRIX G16','ASUS','Gaming Laptop',35000000,'rog.jpg','Available',1),
('Logitech G102','Logitech','Gaming Mouse',500000,'g102.jpg','Available',2),
('Razer BlackWidow','Razer','Mechanical Keyboard',2500000,'blackwidow.jpg','Available',3),
('Razer Kraken','Razer','Gaming Headphone',1800000,'kraken.jpg','Available',4);

INSERT INTO inventories(
    quantity,stock_alert,product_id)
VALUES
(10,5,1),
(50,10,2),
(20,5,3),
(15,5,4);

INSERT INTO carts(user_id) VALUES
(2);


INSERT INTO cart_items(quantity,subtotal,
    cart_id, product_id)
VALUES(    1,    35000000,    1,    1),
(2,1000000,1,2);

INSERT INTO orders(
    order_date,
    total_price,
    status,
    user_id
)
VALUES
(NOW(),36000000,'Pending',2);

INSERT INTO order_items(
    quantity,subtotal,order_id,product_id)
VALUES(1,35000000,1,1),
(2,1000000,1,2);

INSERT INTO reviews(rating,comment,
    user_id,product_id)
VALUES(5,'Laptop rat manh',2,1),
(4,'Mouse ngon',2,2);

-- TRIGGER
DELIMITER $$

CREATE TRIGGER trg_reduce_inventory

AFTER INSERT ON order_items

FOR EACH ROW

BEGIN

    UPDATE inventories

    SET quantity = quantity - NEW.quantity

    WHERE product_id = NEW.product_id;

END$$

DELIMITER ;

-- =====================================
-- FUNCTION
-- =====================================

DELIMITER $$

CREATE FUNCTION CalculateSubtotal(
    productPrice DOUBLE,
    qty INT
)

RETURNS DOUBLE

DETERMINISTIC

BEGIN

    RETURN productPrice * qty;

END$$

DELIMITER ;

-- =====================================
-- PROCEDURE
-- =====================================

DELIMITER $$

CREATE PROCEDURE GetAllProducts()

BEGIN

    SELECT
        p.id,
        p.product_name,
        p.brand,
        p.price,
        i.quantity

    FROM products p

    JOIN inventories i
        ON p.id = i.product_id;

END$$
DELIMITER ;

-- TEST
SELECT * FROM users;
SELECT * FROM products;
SELECT * FROM product_detail_view;
