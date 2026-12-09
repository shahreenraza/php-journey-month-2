CREATE table workout.products(Product_id int AUTO_INCREMENT PRIMARY KEY, Name VARCHAR(100),Category VARCHAR(50),Price DECIMAL(10,2),Created_at Date);
INSERT INTO workout.products (Product_id,Name,Category,Price,Created_at) VALUES
(101,'Tubelight','Electronics',300.50,'2026-04-03'),
(102,'Cruel King','Books',450.00,'2026-12-12'),
(103,'Frock','Clothing',550.55,'2026-07-23'),
(104,'Headphones',   'Electronics',   99.00, '2026-09-15'),
(105,'Smart TV',     'Electronics', 25000.00, '2026-11-20'),
(106,'Notebook Set', 'Books',        150.00, '2026-08-10'),
(107,'Data Science', 'Books',       1200.00, '2026-10-05'),
(108,'T-Shirt',      'Clothing',     299.99, '2026-11-02'),
(109,'Jeans',        'Clothing',    1499.00, '2026-06-18'),
(110,'Power Bank',   'Electronics',  799.00, '2026-12-01');
SELECT * FROM workout.products;