-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: workout
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `customer1`
--

DROP TABLE IF EXISTS `customer1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer1` (
  `Customer_Id` int(11) NOT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`Customer_Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer1`
--

LOCK TABLES `customer1` WRITE;
/*!40000 ALTER TABLE `customer1` DISABLE KEYS */;
INSERT INTO `customer1` VALUES (101,'Shiza','shiza@gmail.com'),(102,'Sahil','sah232@gmail.com'),(103,'Sushma','shaz332@gmail.com'),(104,'Rahul','rah233@gmail.com'),(105,'Shayna','sym@mail.com');
/*!40000 ALTER TABLE `customer1` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `demo_users`
--

DROP TABLE IF EXISTS `demo_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `demo_users` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Email` varchar(100) DEFAULT NULL,
  `Password` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=1002 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `demo_users`
--

LOCK TABLES `demo_users` WRITE;
/*!40000 ALTER TABLE `demo_users` DISABLE KEYS */;
INSERT INTO `demo_users` VALUES (1001,'test@example.com','secret123');
/*!40000 ALTER TABLE `demo_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enquiries`
--

DROP TABLE IF EXISTS `enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enquiries` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `service` varchar(100) DEFAULT NULL,
  `budget` varchar(50) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enquiries`
--

LOCK TABLES `enquiries` WRITE;
/*!40000 ALTER TABLE `enquiries` DISABLE KEYS */;
INSERT INTO `enquiries` VALUES ('enq_6ac246bbd7e6b4.33076987','Shahreen Raza','shahreen.raza772@gmail.com','9865622331','Web Development','$5,000 - $10,000','rtreterfgdsmvdxmk','New','2026-10-04 12:29:47');
/*!40000 ALTER TABLE `enquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `Item_Id` int(11) NOT NULL AUTO_INCREMENT,
  `Order_Id` int(11) DEFAULT NULL,
  `Item_name` varchar(100) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`Item_Id`),
  KEY `Order_Id` (`Order_Id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`Order_Id`) REFERENCES `orders` (`Order_Id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,'Mouse',2,25.00),(2,2,'Keyboard',3,40.00),(3,3,'Monitor',1,55.00),(4,4,'Headset',2,70.00),(5,5,'Laptop',3,85.00),(6,6,'Mouse',1,100.00),(7,7,'Keyboard',2,10.00),(8,8,'Monitor',3,25.00),(9,9,'Headset',1,40.00),(10,10,'Laptop',2,55.00),(11,11,'Mouse',3,70.00),(12,12,'Keyboard',1,85.00),(13,13,'Monitor',2,100.00),(14,14,'Headset',3,10.00),(15,15,'Laptop',1,25.00),(16,16,'Mouse',2,40.00),(17,17,'Keyboard',3,55.00),(18,18,'Monitor',1,70.00),(19,19,'Headset',2,85.00),(20,20,'Laptop',3,100.00),(21,21,'Mouse',1,10.00),(22,22,'Keyboard',2,25.00),(23,23,'Monitor',3,40.00),(24,24,'Headset',1,55.00),(25,25,'Laptop',2,70.00),(26,26,'Mouse',3,85.00),(27,27,'Keyboard',1,100.00),(28,28,'Monitor',2,10.00),(29,29,'Headset',3,25.00),(30,30,'Laptop',1,40.00),(31,31,'Mouse',2,55.00),(32,32,'Keyboard',3,70.00),(33,33,'Monitor',1,85.00),(34,34,'Headset',2,100.00),(35,35,'Laptop',3,10.00),(36,36,'Mouse',1,25.00),(37,37,'Keyboard',2,40.00),(38,38,'Monitor',3,55.00),(39,39,'Headset',1,70.00),(40,40,'Laptop',2,85.00),(41,41,'Mouse',3,100.00),(42,42,'Keyboard',1,10.00),(43,43,'Monitor',2,25.00),(44,44,'Headset',3,40.00),(45,45,'Laptop',1,55.00),(46,46,'Mouse',2,70.00),(47,47,'Keyboard',3,85.00),(48,48,'Monitor',1,100.00),(49,49,'Headset',2,10.00),(50,50,'Laptop',3,25.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `Order_Id` int(11) NOT NULL AUTO_INCREMENT,
  `Customer_Id` int(11) DEFAULT NULL,
  `Order_date` date DEFAULT NULL,
  PRIMARY KEY (`Order_Id`),
  KEY `Customer_Id` (`Customer_Id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`Customer_Id`) REFERENCES `customer1` (`Customer_Id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,101,'2026-10-02'),(2,101,'2026-10-09'),(3,101,'2026-10-16'),(4,101,'2026-10-23'),(5,101,'2026-10-30'),(6,101,'2026-11-02'),(7,101,'2026-11-05'),(8,101,'2026-11-08'),(9,101,'2026-11-11'),(10,101,'2026-11-14'),(11,101,'2026-11-17'),(12,101,'2026-11-20'),(13,101,'2026-11-23'),(14,101,'2026-11-26'),(15,101,'2026-11-29'),(16,101,'2026-12-01'),(17,101,'2026-12-02'),(18,101,'2026-12-03'),(19,101,'2026-12-04'),(20,101,'2026-12-05'),(21,102,'2026-10-04'),(22,102,'2026-10-12'),(23,102,'2026-10-20'),(24,102,'2026-10-28'),(25,102,'2026-11-03'),(26,102,'2026-11-07'),(27,102,'2026-11-12'),(28,102,'2026-11-18'),(29,102,'2026-11-22'),(30,102,'2026-11-27'),(31,102,'2026-12-01'),(32,102,'2026-12-02'),(33,102,'2026-12-03'),(34,102,'2026-12-04'),(35,102,'2026-12-06'),(36,103,'2026-10-06'),(37,103,'2026-10-18'),(38,103,'2026-10-29'),(39,103,'2026-11-06'),(40,103,'2026-11-15'),(41,103,'2026-11-24'),(42,103,'2026-12-01'),(43,103,'2026-12-03'),(44,103,'2026-12-05'),(45,103,'2026-12-06'),(46,104,'2026-10-10'),(47,104,'2026-11-10'),(48,104,'2026-11-28'),(49,104,'2026-12-02'),(50,104,'2026-12-06');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `Product_id` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) DEFAULT NULL,
  `Category` varchar(50) DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL,
  `Created_at` date DEFAULT NULL,
  PRIMARY KEY (`Product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=111 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (101,'Tubelight','Electronics',300.50,'2026-04-03'),(102,'Cruel King','Books',450.00,'2026-12-12'),(103,'Frock','Clothing',550.55,'2026-07-23'),(104,'Headphones','Electronics',99.00,'2026-09-15'),(105,'Smart TV','Electronics',25000.00,'2026-11-20'),(106,'Notebook Set','Books',150.00,'2026-08-10'),(107,'Data Science','Books',1200.00,'2026-10-05'),(108,'T-Shirt','Clothing',299.99,'2026-11-02'),(109,'Jeans','Clothing',1499.00,'2026-06-18'),(110,'Power Bank','Electronics',799.00,'2026-12-01');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-08 20:47:16
