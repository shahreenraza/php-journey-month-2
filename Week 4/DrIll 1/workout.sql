Create database Workout;
Use Workout;
Create table customer1(Customer_Id int Primary key, Name VARCHAR(100), Email VARCHAR(100));
Select * from customer1;
INSERT INTO customer1 (Customer_Id, Name, Email) VALUES(101,'Shiza', 'shiza@gmail.com'),(102,'Sahil','sah232@gmail.com'),(103,'Sushma','shaz332@gmail.com'),(104,'Rahul','rah233@gmail.com'),(105,'Shayna','sym@mail.com');
Select * from customer1;
Create table orders(Order_Id int Primary key, Customer_Id int ,Order_date Date,FOREIGN KEY (Customer_ID) REFERENCES customer1(Customer_ID));
DROP TABLE IF EXISTS orders;

CREATE TABLE orders (Order_Id INT AUTO_INCREMENT PRIMARY KEY,Customer_Id INT,Order_date DATE,FOREIGN KEY (Customer_Id) REFERENCES customer1(Customer_Id));

INSERT INTO orders (Customer_Id, Order_date) VALUES
(101,'2026-10-02'),(101,'2026-10-09'),(101,'2026-10-16'),(101,'2026-10-23'),
(101,'2026-10-30'),(101,'2026-11-02'),(101,'2026-11-05'),(101,'2026-11-08'),
(101,'2026-11-11'),(101,'2026-11-14'),(101,'2026-11-17'),(101,'2026-11-20'),
(101,'2026-11-23'),(101,'2026-11-26'),(101,'2026-11-29'),(101,'2026-12-01'),
(101,'2026-12-02'),(101,'2026-12-03'),(101,'2026-12-04'),(101,'2026-12-05'),
(102,'2026-10-04'),(102,'2026-10-12'),(102,'2026-10-20'),(102,'2026-10-28'),
(102,'2026-11-03'),(102,'2026-11-07'),(102,'2026-11-12'),(102,'2026-11-18'),
(102,'2026-11-22'),(102,'2026-11-27'),(102,'2026-12-01'),(102,'2026-12-02'),
(102,'2026-12-03'),(102,'2026-12-04'),(102,'2026-12-06'),
(103,'2026-10-06'),(103,'2026-10-18'),(103,'2026-10-29'),(103,'2026-11-06'),
(103,'2026-11-15'),(103,'2026-11-24'),(103,'2026-12-01'),(103,'2026-12-03'),
(103,'2026-12-05'),(103,'2026-12-06'),
(104,'2026-10-10'),(104,'2026-11-10'),(104,'2026-11-28'),(104,'2026-12-02'),
(104,'2026-12-06');
SELECT COUNT(*) FROM orders;
SELECT Customer_Id, COUNT(*) FROM orders GROUP BY Customer_Id;
CREATE TABLE order_items(Item_Id int auto_increment Primary key,Order_Id int,Item_name VARCHAR(100),Quantity int,Price DECIMAL(10,2),FOREIGN KEY(Order_ID) REFERENCES Orders (Order_Id));
SHOW TABLES;
DROP TABLE IF EXISTS customer;
DROP TABLE IF EXISTS customers;
SHOW TABLES;
SELECT COUNT(*) FROM orders;
INSERT INTO order_items (Order_Id, Item_name, Quantity, Price)
SELECT Order_Id,
       ELT(1 + (Order_Id % 5), 'Laptop', 'Mouse', 'Keyboard', 'Monitor', 'Headset'),
       1 + (Order_Id % 3),
     10 + (Order_Id % 7) * 15
FROM orders;
SELECT COUNT(*) FROM order_items;
SELECT * FROM order_items;
SELECT customer1.Name,
       SUM(order_items.Quantity * order_items.Price) AS total_revenue
FROM customer1
JOIN orders ON orders.Customer_Id = customer1.Customer_Id
JOIN order_items ON order_items.Order_Id = orders.Order_Id
GROUP BY customer1.Customer_Id, customer1.Name
ORDER BY total_revenue DESC;
SELECT customer1.NAME
FROM customer1
LEFT JOIN orders ON orders.Customer_Id = customer1.Customer_Id
WHERE orders.Order_Id IS NULL  GROUP BY customer1.Name;
SELECT Item_name,
       SUM(Quantity) AS total_sold
From  order_items GROUP BY  Item_name ORDER BY total_sold DESC LIMIT 5;
SELECT order_month,
       AVG(order_total) AS avg_order_value
FROM (
    SELECT orders.Order_Id,
           DATE_FORMAT(orders.Order_date, '%Y-%m') AS order_month,
           SUM(order_items.Quantity * order_items.Price) AS order_total
    FROM orders
    JOIN order_items ON order_items.Order_Id = orders.Order_Id
    GROUP BY orders.Order_Id, order_month
) AS order_totals
GROUP BY order_month
ORDER BY order_month;
SELECT orders.Order_Id, orders.Customer_Id, orders.Order_date, order_items.Item_name
FROM order_items
JOIN orders ON order_items.Order_Id = orders.Order_Id
WHERE order_items.Item_name = 'Laptop';
SELECT   Customer1.name, COUNT(*) AS order_count
FROM     customer1
JOIN     orders ON customer1.customer_Id=orders.Customer_Id
GROUP BY customer1.Customer_Id , customer1.Name
HAVING   COUNT(*) >3;
SELECT DATE_FORMAT(orders.Order_date, '%Y-%m') AS order_month,
       SUM(order_items.Quantity * order_items.Price) AS revenue
FROM orders
JOIN order_items ON order_items.Order_Id = orders.Order_Id
WHERE DATE_FORMAT(orders.Order_date, '%Y-%m') IN (
        DATE_FORMAT(CURDATE(), '%Y-%m'),
        DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m')
      )
GROUP BY order_month
ORDER BY order_month;
