USE wholesale_ajax;

INSERT INTO categories (category_name) VALUES
('Nuoc giai khat'),
('Banh keo'),
('Do gia dung'),
('Thuc pham'),
('Van phong pham');

INSERT INTO products (category_id, product_name, price, stock_quantity) VALUES
(1, 'Nuoc suoi', 5000, 100),
(1, 'Nuoc ngot Pepsi', 10000, 80),
(1, 'Nuoc cam', 12000, 60),
(2, 'Banh quy', 25000, 40),
(2, 'Keo sua', 15000, 50),
(3, 'Ly nhua', 3000, 200),
(3, 'Hop dung thuc pham', 18000, 35),
(4, 'Mi goi', 4500, 150),
(4, 'Gao tui 5kg', 95000, 20),
(5, 'But bi', 5000, 100);
