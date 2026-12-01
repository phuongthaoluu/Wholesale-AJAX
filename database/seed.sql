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


-- Demo data: copy the 10 products above into 99 batches
-- => 1,000 products in total (always the same data, good for benchmarking).
-- Run this file only once on an empty database.
INSERT INTO products (category_id, product_name, price, stock_quantity)
SELECT
    p.category_id,
    CONCAT(p.product_name, ' - Lo ', n.batch),
    p.price,
    20 + (p.product_id * 7 + n.batch * 3) % 180
FROM products p
CROSS JOIN (
    SELECT tens.d * 10 + ones.d + 1 AS batch
    FROM (
        SELECT 0 AS d UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3
        UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6
        UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
    ) AS tens
    CROSS JOIN (
        SELECT 0 AS d UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3
        UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6
        UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
    ) AS ones
) AS n
WHERE n.batch <= 99
ORDER BY n.batch, p.product_id;
