CREATE TABLE workout.demo_users (ID int AUTO_INCREMENT Primary Key, Email VARCHAR(100),Password VARCHAR(50));
INSERT INTO workout.demo_users(ID,Email,Password) VALUES(1001,'test@example.com','secret123');
SELECT * FROM workout.demo_users;