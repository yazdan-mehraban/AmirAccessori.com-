-- MariaDB dump 10.19  Distrib 10.4.21-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: amiraccessori
-- ------------------------------------------------------
-- Server version	10.4.21-MariaDB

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
-- Table structure for table `address`
--

DROP TABLE IF EXISTS `address`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `address` (
  `address_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(20) COLLATE utf8_persian_ci NOT NULL,
  `shahr` varchar(20) COLLATE utf8_persian_ci NOT NULL,
  `ostan` varchar(20) COLLATE utf8_persian_ci NOT NULL,
  `postalcode` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  `houseaddress` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  PRIMARY KEY (`address_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `address`
--

LOCK TABLES `address` WRITE;
/*!40000 ALTER TABLE `address` DISABLE KEYS */;
INSERT INTO `address` VALUES (1,'1','تهران','تهران','1674666833','شمس آباد ، شهید کرد کوچه شریعتی غربی پلا چهارده رنگ 12'),(19,'21','تهران','تهران','1674666833','شمس آباد ، شهید کرد کوچه شریعتی غربی پلا چهارده رنگ 12'),(20,'1','کرج','کرج','1234567890','اق تپه ، بوستان ، فرعی دوم ، بن بست اول ، پلاک 33 واحد 6 '),(21,'1','تهران','تهران','1234567890','تست');
/*!40000 ALTER TABLE `address` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `pass` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (1,'yazdan','09120494740','yzdn1384$');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coil_products`
--

DROP TABLE IF EXISTS `coil_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coil_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  `brand` varchar(20) COLLATE utf8_persian_ci NOT NULL,
  `model` varchar(20) COLLATE utf8_persian_ci NOT NULL,
  `wat` varchar(20) COLLATE utf8_persian_ci NOT NULL,
  `makhzan` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  `list` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  `price` int(100) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `%` int(20) NOT NULL,
  `image` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  `image2` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  `del` int(2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coil_products`
--

LOCK TABLES `coil_products` WRITE;
/*!40000 ALTER TABLE `coil_products` DISABLE KEYS */;
INSERT INTO `coil_products` VALUES (1,'asdfsd','adadsda','adsadasd','aaaaaaa','aaaa','',1000000,100,11,'12.png','13.png',0);
/*!40000 ALTER TABLE `coil_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorite`
--

DROP TABLE IF EXISTS `favorite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `favorite` (
  `fav_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(20) COLLATE utf8mb4_persian_ci NOT NULL,
  `product_id` varchar(20) COLLATE utf8mb4_persian_ci NOT NULL,
  `miz` varchar(20) COLLATE utf8mb4_persian_ci NOT NULL,
  PRIMARY KEY (`fav_id`)
) ENGINE=InnoDB AUTO_INCREMENT=88 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorite`
--

LOCK TABLES `favorite` WRITE;
/*!40000 ALTER TABLE `favorite` DISABLE KEYS */;
INSERT INTO `favorite` VALUES (14,'21','17','pods_products'),(15,'21','16','pods_products');
/*!40000 ALTER TABLE `favorite` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `iqos_products`
--

DROP TABLE IF EXISTS `iqos_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `iqos_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `brand` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `model` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `wat` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `makhzan` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `list` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `%` int(11) NOT NULL,
  `image` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `image2` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `del` varchar(2) COLLATE utf16_persian_ci NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `iqos_products`
--

LOCK TABLES `iqos_products` WRITE;
/*!40000 ALTER TABLE `iqos_products` DISABLE KEYS */;
INSERT INTO `iqos_products` VALUES (1,'ایککاس ایلوما وان','I QOS','ایلوما وان','','','',7900000,100,0,'images (2).jpg','images (2).jpg','1'),(2,'ایککاس ایلوما وان','I QOS','ایلوما وان','','','',7900000,100,0,'images (2).jpg','images (2).jpg','1'),(3,'ایکاس ایلوما ای وان','I QOS','ایلوما ای وان','','','',9900000,100,0,'IQOS-ILUMA-I-ONE-KIT.jpg','IQOS-ILUMA-I-ONE-KIT.jpg','0'),(4,'ایکاس ایلوما وان','I QOS','ایلوما وان','','','',7900000,100,0,'images (2).jpg','images (2).jpg','0'),(5,'ایکاس ایلوما استاندا','I QOS','ایلوما استاندارد','','','',14800000,100,0,'images (3).jpg','images (3).jpg','0'),(6,'ایکاس ایلوما ای استا','I QOS','ایلوما ای استاندارد','','','',16800000,100,0,'images (4).jpg','images (4).jpg','0'),(7,'ایکاس ایلوما ای پرای','I QOS','ایلوما ای پرایم استا','','','',20900000,100,0,'images (5).jpg','images (5).jpg','0'),(8,'دستگاه ایرود','I ROD','','','','',3350000,100,0,'Irod-X3-1.jpg','Irod-X3-1.jpg','0');
/*!40000 ALTER TABLE `iqos_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `juice_products`
--

DROP TABLE IF EXISTS `juice_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `juice_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `brand` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `model` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `wat` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `makhzan` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `price` int(20) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `%` int(20) NOT NULL,
  `image` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `image2` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `del` int(2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `juice_products`
--

LOCK TABLES `juice_products` WRITE;
/*!40000 ALTER TABLE `juice_products` DISABLE KEYS */;
INSERT INTO `juice_products` VALUES (1,'جویس نستی آناناس لیموناد حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'ananas limo.webp','ananas limo.webp',0),(2,'جویس نستی انار انگور حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'anar ang.webp','anar ang.webp',0),(3,'جویس نستی انار انگور حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'anar ang.webp','anar ang.webp',1),(4,'جویس نستی انبه و انگور فرنگی حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'anbe angf.webp','',0),(5,'جویس نستی آلوِرا انگور حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'ang alo.webp','ang alo.webp',0),(6,'جویس نستی انگور فرنگی حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'ang frngi.webp','ang frngi.webp',0),(7,'جویس نستی انگور و میکس بری حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'ang mix beri.webp','ang mix beri.webp',0),(8,'جویس نستی انگور یخ حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'ang ykh.webp','ang ykh.webp',0),(9,'جویس نستی کارامل تنباکو حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'carm t.webp','carm t.webp',0),(10,'جویس نستی کارامل تنباکو حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'carm t.webp','carm t.webp',0),(11,'جویس نستی تنباکو کارامل حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'carm t1.webp','carm t1.webp',0),(12,'جویس نستی انرژی زا توت فرنگی حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'enerzhi.webp','enerzhi.webp',0),(13,'جویس نستی قلیان تمشک و انگور حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'gh ang.webp','gh ang.webp',0),(14,'جویس نستی قلیان لیمو نعناع حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'gh limo nana.webp','gh limo nana.webp',0),(15,'جویس نستی هندوانه توت فرنگی حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'hndone tot.webp','hndone tot.webp',0),(16,'جویس نستی هندوانه یخ حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'hndone tot.webp','hndone tot.webp',0),(17,'جویس نستی هندوانه توت فرنگی حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'hndone tot.webp','hndone tot.webp',0),(18,'جویس نستی هلو لیموناد حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'holo limonad.webp','holo limonad.webp',0),(19,'جویس نستی انگور فرنگی لیموناد حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'limonad ang frng.webp','limonad ang frng.webp',0),(20,'جویس نستی انار و میکس بری حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'mix beri anar.webp','mix beri anar.webp',0),(21,'جویس نستی انگور ومیکس بری حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'nana yakh.webp','nana yakh.webp',0),(22,'جویس نستی نعناع یخ حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'nana yakh.webp','nana yakh.webp',0),(23,'جویس نستی ردبول انرژی زا حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'red enrzhi.webp','red enrzhi.webp',0),(24,'جویس نستی توت فرنگی کیوی حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'tot kiwi.webp','tot kiwi.webp',0),(25,'جویس نستی تمشک و توت فرنگی حجم 60 میل نیکوتین 3-6','','','','',990000,100,10,'tot kiwi.webp','tot kiwi.webp',0),(26,'جویس نستی توت فرنگی حجم 30 میل نیکوتین 3-6','','','','',990000,100,10,'tot.webp','tot.webp',0),(27,'FLOW_TEST_1798581488','TestBrand','M1','','',1000,5,0,'','',1);
/*!40000 ALTER TABLE `juice_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_transactions`
--

DROP TABLE IF EXISTS `payment_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_code` varchar(40) NOT NULL DEFAULT '',
  `user_id` int(11) NOT NULL DEFAULT 0,
  `amount` int(11) NOT NULL DEFAULT 0,
  `provider` varchar(40) NOT NULL DEFAULT 'simulated',
  `provider_ref` varchar(64) NOT NULL DEFAULT '',
  `status` varchar(20) NOT NULL DEFAULT 'initiated',
  `created_at` varchar(30) NOT NULL DEFAULT '',
  `verified_at` varchar(30) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `idx_pay_ref` (`provider_ref`),
  KEY `idx_pay_order` (`order_code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_transactions`
--

LOCK TABLES `payment_transactions` WRITE;
/*!40000 ALTER TABLE `payment_transactions` DISABLE KEYS */;
INSERT INTO `payment_transactions` VALUES (1,'AA-261202-B1B9FB',1,1010000,'simulated','SIM-D3AEA365B171','failed','2026-12-02 17:24:52','2026-12-02 17:24:52'),(2,'AA-261202-B1B9FB',1,1010000,'simulated','SIM-27686DAF03B0','paid','2026-12-02 17:24:52','2026-12-02 17:24:52'),(3,'AA-261202-FE9929',1,1010000,'simulated','SIM-774814A717B0','failed','2026-12-02 17:25:19','2026-12-02 17:25:19'),(4,'AA-261202-FE9929',1,1010000,'simulated','SIM-3185D4133227','paid','2026-12-02 17:25:19','2026-12-02 17:25:19'),(5,'AA-261230-58461C',1,5741000,'simulated','SIM-9AEEE6E7C61E','failed','2026-12-30 01:28:08','2026-12-30 01:28:08'),(6,'AA-261230-58461C',1,5741000,'simulated','SIM-CA677B80DC64','paid','2026-12-30 01:28:08','2026-12-30 01:28:08');
/*!40000 ALTER TABLE `payment_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `podekbar_products`
--

DROP TABLE IF EXISTS `podekbar_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `podekbar_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `brand` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `model` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `wat` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `makhzan` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `price` int(20) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `%` int(20) NOT NULL,
  `image` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `image2` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `del` int(2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `podekbar_products`
--

LOCK TABLES `podekbar_products` WRITE;
/*!40000 ALTER TABLE `podekbar_products` DISABLE KEYS */;
INSERT INTO `podekbar_products` VALUES (1,'پاد یکبارمصرف 600 پاف ایگنایت نیکوتین2-5','','','','',390000,100,10,'py1.webp','py1.webp',1),(2,'پاد یکبارمصرف 600 پاف ایگنایت نیکوتین2-5','','','','',390000,100,10,'py1.webp','py1.webp',1),(3,'وزول 12000 پاف بلو رزبری یخ','vozol','12000','','',1980000,100,0,'blu raz 12000 v.jpg','blu raz 12000 v.jpg',0),(4,'وزول 12000 کیوی پشن فروت گواوا','vozol','12000','','',1980000,100,0,'k.p.g 12000 v .jpg','k.p.g 12000 v .jpg',0),(5,'وزول 12000 انبه یخ','vozol','12000','','',1980000,100,0,'mango 12000 v.jpg','mango 12000 v.jpg',0),(6,'وزول 12000 میکس بری','vozol','120000','','',1980000,100,0,'mix beri 12000 v.jpg','mix beri 12000 v.jpg',0),(7,'وزول 12000 اناناس نارگیل یخ','vozol','12000','','',1980000,100,0,'pinacolada 12000 v.jpg','pinacolada 12000 v.jpg',0),(8,'وزول 12000 تنباکو','vozol','12000','','',1980000,100,0,'tobaco 12000 v.jpg','tobaco 12000 v.jpg',0),(9,'وزول 12000 هندوانه توت فرنگی','vozol','12000','','',1980000,100,0,'ws 12000 v.jpg','ws 12000 v.jpg',0),(10,'وزول 12000 هلو انبه هندوانه','vozol','12000','','',1980000,100,0,'p.m.w 12000 v.jpg','p.m.w 12000 v.jpg',0),(11,'وزول 12000 هندوانه یخ','vozol','12000','','',1980000,100,0,'watermalon 12000 v.jpg','watermalon 12000 v.jpg',0),(12,'وزول 20000 لاو','vozol','','','',2580000,100,5,'love 20000 v.jpg','love 20000 v.jpg',0),(13,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',0),(14,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(15,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(16,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(17,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(18,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(19,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(20,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(21,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(22,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(23,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(24,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(25,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(26,'وزول 20000 میکس بری','vozol','','','',2580000,100,5,'mix beri 20000 v.jpg','mix beri 20000 v.jpg',1),(27,'وزول 20000 توت فرنگی کیوی','vozol','','','',2580000,100,0,'vozol-20000-star-strawberry-kiwi-vozolturkiye-500x500-min.jpg','vozol-20000-star-strawberry-kiwi-vozolturkiye-500x500-min.jpg',0),(28,'وزول 20000 پرتقال اناناس لیچی','vozol','','','',2580000,100,5,'vozol-20000-orange-pineapple-lychee-starff20k-slt-500x500-min.jpg','vozol-20000-orange-pineapple-lychee-starff20k-slt-500x500-min.jpg',0),(29,'وزول 20000 تمشک هندوانه','vozol','','','',2580000,100,5,'vozol-20000-raspberry-watermelon.jpg','vozol-20000-raspberry-watermelon.jpg',0),(30,'وزول 20000 عطر لیمو','vozol','','','',2580000,100,5,'vozol-20000-perfume-lemon-str-500x500-min.jpg','vozol-20000-perfume-lemon-str-500x500-min.jpg',0),(31,'وزول 20000 هندوانه یخ','vozol','','','',2580000,100,5,'vozol-star-20000-watermelon-ice-500x500-min.jpg','vozol-star-20000-watermelon-ice-500x500-min.jpg',0),(32,'وزول 20000 توت فرنگی انبه','vozol','','','',2580000,100,5,'vozol-star-20000-strawberry-mango.jpg','vozol-star-20000-strawberry-mango.jpg',0),(33,'وزول 20000 گیلاس نوشابه','vozol','','','',2580000,100,5,'vozol-20000-cherry-cola-vzlpuf-500x500-min-1.jpg','vozol-20000-cherry-cola-vzlpuf-500x500-min-1.jpg',0),(34,'وزول 20000 گیلاس نوشابه','vozol','','','',2580000,100,5,'vozol-20000-cherry-cola-vzlpuf-500x500-min-1.jpg','vozol-20000-cherry-cola-vzlpuf-500x500-min-1.jpg',1),(35,'وزول 20000 هلو انبه هندوانه','vozol','','','',2580000,100,5,'vozol-star-20000-peach-mango-watermelon.jpg','vozol-star-20000-peach-mango-watermelon.jpg',0),(36,'وزول 50000 بلوبری یخ','vozol','','','',4150000,100,5,'images (1).jpg','images (1).jpg',0),(37,'وزول 50000 هندوانه یخ','vozol','','','',4150000,100,5,'images.jpg','images.jpg',0),(38,'الفبار 6000 سیب هلو','elfbar','','','',890000,100,5,'apple-peach-300x300-1.jpg','apple-peach-300x300-1.jpg',0),(39,'الفبار 6000 بدون طمع','elfbar','','','',890000,100,5,'clear-300x300-1.jpg','clear-300x300-1.jpg',0),(40,'الفبار 6000 اب هاو','elfbar','','','',890000,100,5,'juicy-peach-300x300-1.jpg','juicy-peach-300x300-1.jpg',0),(41,'الفبار 6000 انگور یخ','elfbar','','','',890000,100,5,'grape-ice-300x300-1.jpg','grape-ice-300x300-1.jpg',0),(42,'نستی 50000 هلو یخ','nasty','','','',3080000,100,5,'شهاب-7-2-287x287.jpg','شهاب-7-2-287x287.jpg',0),(43,'نستی 50000 توت فرنگی یخ','nasty','','','',3080000,100,5,'شهاب-9-3-287x287.jpg','شهاب-9-3-287x287.jpg',0),(44,'نستی 50000 هندوانه یخ','nasty','','','',3080000,100,5,'شهاب-11-3-287x287.jpg','شهاب-11-3-287x287.jpg',0),(45,'نستی 50000 انگور یخ','nasty','','','',3080000,100,5,'شهاب-4-4-287x287.jpg','شهاب-4-4-287x287.jpg',0),(46,'نستی 50000 میکس بری','nasty','','','',3080000,100,5,'شهاب-6-2-287x287.jpg','شهاب-6-2-287x287.jpg',0),(47,'نستی 50000 گیلاس نوشابه','nasty','','','',3080000,100,5,'شهاب-13-5-287x287.jpg','شهاب-13-5-287x287.jpg',0),(48,'رایپ ویپز 40000 انگور یخ','raipe vapes','','','',2890000,100,5,'ویپ-شهاب-7-287x287.jpg','ویپ-شهاب-7-287x287.jpg',0),(49,'رایپ ویپز 40000 بلورزبری یخ','raipe vapes','','','',2890000,100,5,'ویپ-شهاب-8-287x287.jpg','ویپ-شهاب-8-287x287.jpg',0),(50,'رایپ ویپز 40000 توت فرنگی هندوانه یخ','raipe vapes','','','',2890000,100,5,'ویپ-شهاب-4-287x287.jpg','ویپ-شهاب-4-287x287.jpg',0),(51,'رایپ ویپز 40000 هلو یخ','raipe vapes','','','',2890000,100,5,'ویپ-شهاب-5-287x287.jpg','ویپ-شهاب-5-287x287.jpg',0),(52,'یکبار مصرف اونتو 5000 پشمک','onto','','','',570000,100,5,'pashmak.jpg','pashmak.jpg',0),(53,'یکبار مصرف اونتو 5000 هلو انبه هندوانه','onto','','','',570000,100,5,'pech-mango-wetermelon.jpg','pech-mango-wetermelon.jpg',0),(54,'یکبار مصرف اونتو 5000 ردبول','onto','','','',570000,100,5,'red-enerji.jpg','red-enerji.jpg',0),(55,'یکبار مصرف اونتو 5000 توت فرنگی ادامس','onto','','','',570000,100,5,'straw-bubbl.jpg','straw-bubbl.jpg',0),(56,'یکبار مصرف اونتو 5000 تمشک گووا','onto','','','',570000,100,5,'guava-blubleery.jpg','guava-blubleery.jpg',0),(57,'یکبار مصرف اونتو 5000 میکس میوه','onto','','','',570000,100,5,'mix-5000.jpg','mix-5000.jpg',0),(58,'یکبار مصرف اونتو 5000 میکس میوه','onto','','','',570000,100,5,'mix-5000.jpg','mix-5000.jpg',0);
/*!40000 ALTER TABLE `podekbar_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `podmod_products`
--

DROP TABLE IF EXISTS `podmod_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `podmod_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `brand` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `model` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `wat` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `makhzan` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `price` int(20) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `%` int(20) NOT NULL,
  `image` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `image2` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `del` int(2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `podmod_products`
--

LOCK TABLES `podmod_products` WRITE;
/*!40000 ALTER TABLE `podmod_products` DISABLE KEYS */;
INSERT INTO `podmod_products` VALUES (1,'dadadad','dadadada','dadadad','adadada','adadada',10000000,100,11,'12.png','13.png',1);
/*!40000 ALTER TABLE `podmod_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pods_products`
--

DROP TABLE IF EXISTS `pods_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pods_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `brand` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `model` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `wat` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `makhzan` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `list` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `price` int(20) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `%` int(20) NOT NULL,
  `image` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `image2` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `del` varchar(2) COLLATE utf16_persian_ci NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pods_products`
--

LOCK TABLES `pods_products` WRITE;
/*!40000 ALTER TABLE `pods_products` DISABLE KEYS */;
INSERT INTO `pods_products` VALUES (1,'ویپ پاد ووپوو آرگاس پی 3 Voopoo Argus P3 Pod','','','','','',4500000,100,10,'6.png','4.png','1'),(2,'For Sale SMOK NOVO MASTER BOX 30W Australia Pod System','','','','','',2000000,100,12,'12345.jpg','54321.webp','1'),(3,'Aspire Rover Plus Mod Vape Kit | Free E-Liquid & UK Delivery — 88Vape','','','','','',2350000,100,20,'podyazdan.webp','podyazdan2.webp','1'),(5,'1','','','','','',0,100,3,'4','5','1'),(6,'1','','','','','',0,100,1,'1','1','1'),(7,'yazdanpod','','','','','',0,100,17,'1.webp','5.png','1'),(8,'kun','','','','','',0,100,12,'5.png','5.png','1'),(9,'kun','','','','','',1500000,100,12,'5.png','5.png','1'),(10,'پاد سیستم از برند اسموک با کارتریج اضافه','','','','','',1000000,100,12,'5.png','5.png','1'),(11,'پاد سیستم از برند اسموک با کارتریج اضافه','','','','','',1000000,100,12,'5.png','5.png','1'),(12,'pod new','','','','','',1000000,100,5,'pod1.webp','pod2.webp','1'),(13,'test','','','','','',0,100,0,'test','test','1'),(14,'پادمادargus','voopoo','p2','وات 30','1100 mah','',6750000,100,3,'12.png','13.png','1'),(15,'پاد ووپو خیلی خوب و عالی','VOOPOO','آرگاس پی 3 Argus P3','دارد 50 وات الی 60 و','1200mAp','',1500000,100,7,'4.png','6.png','1'),(16,'پاد ارگاس p2','voopoo','p2','دارد','3میل','',5980000,100,5,'p2.jpg','p2.jpg','0'),(17,'پاد ارگاس p1','voopoo','p1','ندارد','3میل','',4980000,100,5,'p1.jpg','p1.jpg','0'),(18,'','','','','','',0,100,0,'','','1'),(19,'پاد ارگاس p3','voopoo','p3','دارد','3میل','',6980000,100,5,'p3.jpg','p3.jpg','0'),(20,'پاد ارگاس A','voopoo','A','دارد','3میل','',6280000,100,5,'argus a.jpg','argus a.jpg','0'),(21,'پ','','','','','',0,100,0,'','','1'),(22,'پاد اکسراس 5نانو','vaporesso','5نانو','دارد','3میل','',6980000,100,5,'xros 5 nano.jpg','xros 5 nano.jpg','0'),(23,'پاد اکسراس 5','vaporesso','5','دارد','3میل','',6780000,100,5,'xros 5.jpg','xros 5.jpg','0'),(24,'پاد اکسراس 3 نانو','vaporesso','3نانو','دارد','3میل','',4580000,100,5,'xros 3 nano.jpg','xros 3 nano.jpg','0'),(25,'پاد اورسا نانو  S','lost vape','nano s','ندارد','2میل','',2980000,100,5,'nano s.jpg','nano s.jpg','0'),(26,'پاد اورسا بیبی 3 پرو','lost vape','اورسا بیبی 3 پرو','دارد','2میل','',6890000,100,5,'3 pro.jpg','3 pro.jpg','0'),(27,'پاد g5 lite','uwell','g5 lite','ندارد','3میل','',4350000,100,5,'g5 lite.jpg','g5 lite.jpg','0'),(28,'پاد g4 pro','uwell','g4 pro','دارد','3میل','',6930000,100,5,'g4 pro.jpg','g4 pro.jpg','0'),(29,'پاد g3 pro','uwell','g3 pro','دارد','2میل','',4380000,100,5,'g3 pro.jpg','g3 pro.jpg','0'),(30,'پاد قلمی g3 pro','uwell','g3 pro','دارد','2میل','',4280000,100,5,'g3 pro2.jpg','g3 pro2.jpg','0'),(31,'پاد g4 mini','uwell','g4 mini','ندارد','3میل','',3380000,100,5,'g4 mini.jpg','g4 mini.jpg','0'),(32,'پاد g3 lite','uwell','g3 lite','ندارد','2میل','',3280000,100,5,'g3 lite.jpg','g3 lite.jpg','0'),(33,'پاد horiz ultra','pava','horiz ultra','دارد','2میل','',10980000,100,5,'pava.jpg','pava.jpg','0'),(34,'پاد oxva xlim pro','oxva','xlim pro','دارد','2میل','',6150000,100,5,'xlim pro.jpg','xlim pro.jpg','0'),(35,'پاد koko gk3','uwell','gk3','دارد','2میل','',3350000,100,5,'gk3.jpg','gk3.jpg','0'),(36,'پاد xlim go','oxva','xlim go','ندارد','2میل','',3180000,100,5,'xlim go.jpg','xlim go.jpg','0'),(37,'پاد ساندر Q','geekvape','ساندر Q','ندارد','2میل','',2830000,100,5,'q.jpg','q.jpg','0'),(38,'ساندر Q2 پاد','geekvape','ساندر Q2','ندارد','2میل','',2980000,100,5,'q2.jpg','q2.jpg','0'),(39,'پاد az3','uwell','az3','ندارد','2میل','',3180000,100,5,'az3.jpg','az3.jpg','0'),(40,'پاد koko gk2','uwell','koko gk2','ندارد','2میل','',3450000,100,5,'gk2.jpg','gk2.jpg','0'),(41,'پاد اورسا cap','lost vape','اورسا cap','ندارد','2میل','',3680000,100,5,'cap.jpg','cap.jpg','0'),(42,'پاد اورسا nano2','lost vape','nano2','ندارد','2میل','',3400000,100,5,'nano2.jpg','nano2.jpg','0'),(43,'پاد اورذسا پاکت','lost vape','ursa pocket','دارد','2میل','',4250000,100,5,'pocket.jpg','pocket.jpg','0'),(44,'پاد اکو نانو پرو','vaporesso','eco nano pro','دارد','6میل','',3650000,100,5,'eco pro.jpg','eco pro.jpg','0'),(45,'پاد aegis nano','geekvape','aegis nano','ندارد','2میل','',5250000,100,5,'aegis.jpg','aegis.jpg','0'),(46,'پاد koko G5','uwell','koko G5','دارد','3میل','',4850000,100,5,'koko g5.jpg','koko g5.jpg','0'),(47,'پاد galaxy s360','lost vape','galaxy s360','ندارد','2میل','',4180000,100,5,'s360.jpg','s360.jpg','0');
/*!40000 ALTER TABLE `pods_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `price_audit_log`
--

DROP TABLE IF EXISTS `price_audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `price_audit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `operation_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `product_table` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `brand` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `old_price` int(11) NOT NULL,
  `new_price` int(11) NOT NULL,
  `operation_type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adjustment_value` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_operation` (`operation_id`),
  KEY `idx_product` (`product_table`,`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `price_audit_log`
--

LOCK TABLES `price_audit_log` WRITE;
/*!40000 ALTER TABLE `price_audit_log` DISABLE KEYS */;
INSERT INTO `price_audit_log` VALUES (1,'test-1310349c','test','juice_products',3,'TEST-REDESIGN-003920','Smoke',100000,110000,'percent_increase',10.00,'2026-11-23 00:39:20'),(2,'test-op','test','juice_products',4,'TEST-REDESIGN-004435','Smoke',100000,110000,'percent_increase',10.00,'2026-11-23 00:44:35');
/*!40000 ALTER TABLE `price_audit_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sabad`
--

DROP TABLE IF EXISTS `sabad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sabad` (
  `sabad_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(8) NOT NULL,
  `product_id` int(8) NOT NULL,
  `tedad` int(3) NOT NULL,
  `miz` varchar(20) COLLATE utf8mb4_persian_ci NOT NULL,
  `choice` varchar(100) COLLATE utf8mb4_persian_ci NOT NULL,
  PRIMARY KEY (`sabad_id`),
  KEY `idx_sabad_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=90 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sabad`
--

LOCK TABLES `sabad` WRITE;
/*!40000 ALTER TABLE `sabad` DISABLE KEYS */;
INSERT INTO `sabad` VALUES (25,21,19,1,'pods_products',''),(84,21,16,1,'pods_products','black'),(85,21,14,2,'pods_products','');
/*!40000 ALTER TABLE `sabad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salt_products`
--

DROP TABLE IF EXISTS `salt_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `salt_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `brand` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `model` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `wat` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `makhzan` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `list` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `price` int(20) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `%` int(20) NOT NULL,
  `image` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `image2` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `del` int(2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=131 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salt_products`
--

LOCK TABLES `salt_products` WRITE;
/*!40000 ALTER TABLE `salt_products` DISABLE KEYS */;
INSERT INTO `salt_products` VALUES (1,'','','','','','',0,100,0,'','',1),(2,'pod','','','','','',1222,100,10,'pod1.webp','pod2.webp',1),(3,'pod','','','','','',1222,100,10,'pod1.webp','pod2.webp',1),(4,'','','','','','',0,100,0,'','',1),(5,'drkht','','','','','',200000,100,20,'amir1.webp','',1),(6,'سالت دکتر ویپ تنباکو بستنی حجم 30 میل نیکوتین 30-50','','','','','',13900000,100,5,'amir3.jpg','',1),(7,'سالت دکتر ویپ تنباکو بستنی حجم 30 میل نیکوتین 30-50','','','','','',12900000,100,5,'amir3.jpg','',1),(8,'hj','','','','','',200000,100,5,'amir1.webp','',1),(9,'دکتر ویپ','','','','','',1200000,100,4,'amir1.webp','',1),(10,'sdasdsad','','','','','',111111,100,2,'amir222.webp','',1),(11,'سالت دکتر ویپ چیزکیک حجم 30میل نیکوتین50-30','','','','','',12900000,100,5,'amir4.webp','',1),(12,'سالت دکتر ویپ تنباکو کارامل بستنی حجم 30میل نیکوتین30 -50','دکتر وی','','کارامل بستنی','50-30','',2300000,100,5,'amir222.jpg','amir222.jpg',0),(13,'سالت دکتر ویپ چیزکیک حجم 30 میل نیکوتین 30-50','','','','','',2300000,100,5,'amir2.jpg','amir2.jpg',0),(14,'سالت دکتر ویپ موز یخ بستنی حجم 30میل نیکوتین 30-50','','','','','',2300000,100,5,'amir22.jpg','amir22.jpg',0),(15,'سالت دکتر ویپ میوه های استوایی حجم 30 میل نیکوتین 30 -50','','','','','',2300000,100,5,'amir4.jpg','amir4.jpg',0),(16,'سالت دکتر ویپ گلد لیچی انبه حجم 30 میل نیکوتین 30-50','','','','','',2300000,100,5,'amir5.jpg','amir5.jpg',0),(17,'سالت دکتر ویپ اسموتی بستنی یخ حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'amir6.jpg','amir6.jpg',0),(18,'سالت دکتر ویپ گلد لیچی انبه یخ حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'amir7.jpg','amir7.jpg',0),(19,'سالت دکتر ویپ لیمو یخ حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'amir8.jpg','amir8.jpg',0),(20,'سالت دکتر ویپ انگور یخ حجم 30میل نیکوتین30-50','','','','','',1390000,100,10,'amir9.jpg','amir9.jpg',0),(21,'سالت دکتر ویپ انگور حجم30میل نیکوتین30-50','','','','','',1390000,100,10,'amir10.jpg','amir10.jpg',0),(22,'سالت دکتر ویپ میکس ترش حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'amir11.jpg','amir11.jpg',0),(23,'سالت دکتر ویپ اسموتی آناناس نارگیل حجم 30میل نیکوتین30-50','','','','','',1390000,100,10,'amir12.jpg','amir12.jpg',0),(24,'سالت دکتر ویپ پشمک و انگور فرنگی یخ حجم30میل نیکوتین30-50','','','','','',1390000,100,10,'amir13.jpg','amir13.jpg',0),(25,'سالت نستی بلورزبری حجم 30میل نیکوتین -50-35','','','','','',10500000,100,10,'amir15.jpg','',1),(26,'سالت نستی بلورزبری حجم 30میل نیکوتین 35-50','','','','','',10500000,100,10,'amir15.jpg','',1),(27,'سالت نستی بلورزبری حجم 30میل نیکوتین 35-50','','','','','',10500000,100,10,'amir15.jpg','',1),(28,'سالت نستی بلورزبری حجم 30میل نیکوتین 35-50','','','','','',10500000,100,10,'amir15.jpg','',1),(29,'سالت نستی بلورزبری حجم','','','','','',0,100,0,'','',1),(30,'سالت نستی بلوبری تمشک حجم 30میل نیکوتین35-50','','','','','',1050000,100,7,'amir15.jpg','amir15.jpg',0),(31,'سالت نستی انگور و میکس بری حجم 30میل نیکوتین35-50','','','','','',1050000,100,7,'amir16.jpg','amir16.jpg',0),(32,'سالت نستی تمشک و هندوانه حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amir17.jpg','amir17.jpg',0),(33,'سالت نستی دوسیب حجم30میل نیکوتین 35-50','','','','','',1050000,100,7,'amir10.webp','amir10.webp',0),(34,'سالت نستی انبه و انگور فرنگی حجم 30میل نیکوتین35-50','','','','','',1050000,100,7,'2.webp','2.webp',0),(35,'سالت نستی کارامل تنباکو حجم30میل نیکوتین 35-50','','','','','',1050000,100,7,'4a.webp','4a.webp',0),(36,'سالت نستی شیر توت فرنگی حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'a1.webp','a1.webp',0),(37,'سالت نستی انبه موز حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'q1.webp','q1.webp',0),(38,'سالت نستی کوبانو حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'q1.png','q1.png',0),(39,'سالت نستی آلبالو کولا حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amir25.jpg','amir25.jpg',0),(40,'سالت نستی توت فرنگی انبه حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amir26.jpg','amir26.jpg',0),(41,'سالت نستی قلیان لیمو نعناع حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amir27.jpg','amir27.jpg',0),(42,'سالت نستی انار و میکس بری حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amir1.png','amir1.png',0),(43,'سالت نستی کیوی توت فرنگی حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali1.jpg','amirali1.jpg',0),(44,'سالت نستی انبه حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali2.jpg','amirali2.jpg',0),(45,'سالت نستی انبه یخ حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali1.webp','amirali1.webp',0),(46,'سالت نستی هندوانه یخ حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali2.webp','amirali2.webp',0),(47,'سالت نستی انگور فرنگی سیاه حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali3.webp','amirali3.webp',0),(48,'سالت نستی ردبول حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali4.webp','amirali4.webp',0),(49,'سالت نستی هلو لیموناد حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali5.jpg','amirali5.jpg',0),(50,'سالت نستی انار انگور حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali6.webp','amirali6.webp',0),(51,'سالت نستی سیب ترش حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali7.jpg','amirali7.jpg',0),(52,'سالت نستی آدامس نعناع حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali8.jpg','',1),(53,'سالت نستی آدامس نعناع حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali8.jpg','amirali8.jpg',0),(54,'سالت نستی لیچی حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali9.webp','amirali9.webp',0),(55,'سالت نستی انبه سبز حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali10.webp','amirali10.webp',0),(56,'سالت نستی کیوی پشن فروت گواوا حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali11.jpg','amirali11.jpg',0),(57,'سالت نستی طالبی نعناع حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali12.jpg','amirali12.jpg',0),(58,'سالت نستی |آناناس لیموناد حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali13.peg','',1),(59,'سالت نستی آناناس لیموناد حجم30 نیکوتین35-50','','','','','',1050000,100,7,'amirali13.jpg','amirali13.jpg',0),(60,'سالت نستی انگور سیاه لیموناد حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali14.jpg','amirali14.jpg',0),(61,'سالت نستی کارامل تنباکو حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali15.webp','amirali15.webp',0),(62,'سالت نستی بادام تنباکو حجم30میل نیکوتین35-50','','','','','',1830000,100,5,'amirali17.webp','amirali17.webp',0),(63,'سالت نستی بلوبری حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali18.jpg','amirali18.jpg',0),(64,'سالت نستی انگور سوپر یخ حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali19.jpg','amirali19.jpg',0),(65,'سالت نستی انار انگور حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali20.jpg','amirali20.jpg',0),(66,'سالت نستی هلو یخ حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali21.webp','amirali21.webp',0),(67,'سالت نستی موهیتو ردبول حجم30میل نیکوتین35-50','','','','','',1050000,100,7,'amirali22.webp','amirali22.webp',0),(68,'سالت پادسالت انگور یخ حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii1.webp','amiralii1.webp',0),(69,'سالت پادسالت تمشک موهیتو(یخی) حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii2.webp','amiralii2.webp',0),(70,'سالت پادسالت سیب قرمز (یخ) حجم 30میل نیکوتین','','','','','',1330000,100,5,'amiralii3.webp','amiralii3.webp',0),(71,'سالت پادسالت پاستیل خرسی حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii4.webp','amiralii4.webp',0),(72,'سالت پادسالت انگور و میکس بری حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amralii.webp','amralii.webp',0),(73,'سالت پادسالت کیوی توت فرنگی (یخ) حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii.jpg','amiralii.jpg',0),(74,'سالت پادسالت کافه(قهوه) حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii1.jpeg','amiralii1.jpeg',0),(75,'سالت پادسالت رویال تنباکو حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii2.jpg','amiralii2.jpg',0),(76,'سالت پادسالت پرتقال انبه لیمو حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii4.jpg','amiralii4.jpg',0),(77,'سالت پادسالت آلبالو یخ حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii6.webp','amiralii6.webp',0),(78,'سالت پادسالت طالبی یخ حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii7.jpg','amiralii7.jpg',0),(79,'سالت پادسالت آناناس پشن فروت لیمو حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii8.webp','amiralii8.webp',0),(80,'سالت پادسالت تنباکو ویرجینیا گلد حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii10.webp','amiralii10.webp',0),(81,'سالت پادسالت تنباکو خالص حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii11.webp','amiralii11.webp',0),(82,'سالت پادسالت لیمو تمشک پشن فروت حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amirali13.webp','amirali13.webp',0),(83,'سالت پادسالت اسموتی تمشک سیب قرمز یخ حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii13.webp','amiralii13.webp',0),(84,'سالت پادسالت آناناس یخ حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii15.jpeg','amiralii15.jpeg',0),(85,'سالت پادسالت نعناع یخ حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii16.webp','amiralii16.webp',0),(86,'سالت پادسالت پاستیل خرسی توت فرنگی حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii18.jpg','amiralii18.jpg',0),(87,'سالت پادسالت انگور سفید خیار سیب ترش حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii20.webp','amiralii20.webp',0),(88,'سالت پادسالت آدامس بادکنکی حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii21.webp','amiralii21.webp',0),(89,'سالت پادسالت توتون سیگار حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii22.jpg','amiralii22.jpg',0),(90,'سالت پادسالت نعناع تنباکو حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amirali12.jpeg','amirali12.jpeg',0),(91,'سالت پادسالت بلک جک حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii23.jpeg','amiralii23.jpeg',0),(92,'سالت پادسالت تنباکو شراب حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii24.webp','amiralii24.webp',0),(93,'سالت پادسالت مارشمالو توت فرنگی حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii26.webp','amiralii26.webp',0),(94,'سالت پادسالت تنباکو کارامل حجم30میل نیکوتین25-50','','','','','',1330000,100,5,'amiralii276.webp','amiralii276.webp',0),(95,'سالت ویگاد هندوانه یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'aamir.webp','aamir.webp',0),(96,'سالت ویگاد تنباکو خامه و وانیل حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'aamir1.webp','aamir1.webp',0),(97,'سالت ویگاد تنباکو وانیل حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'aamir2.webp','aamir2.webp',0),(98,'سالت ویگاد تنباکو عسل کارامل حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'aamir3.webp','aamir3.webp',0),(99,'سالت ویگاد موز یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'moz.jpg','moz.jpg',0),(100,'سالت ویگاد توت فرنگی حجم 30میل نیکوتین 25-50','','','','','',1390000,100,10,'ty.webp','ty.webp',0),(101,'سالت ویگاد توت فرنگی یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'ty1.webp','ty1.webp',0),(102,'سالت ویگاد انبه حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'an.webp','an.webp',0),(103,'سالت ویگاد انبه یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'any.webp','any.webp',0),(104,'سالت ویگاد توباکو درای(تنباکو خشک) حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'t.webp','t.webp',0),(105,'سالت ویگاد توباکو درای یخ(تنباکو خشک خنک) حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'t11.webp','t11webp',0),(106,'سالت ویگاد نعناع یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'n.webp','n.webp',0),(107,'سالت ویگاد طالبی هندوانه حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'th.webp','th.webp',0),(108,'سالت ویگاد سیب ترش یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'st.webp','st.webp',0),(109,'سالت ویگاد سیب ترش حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'s.webp','s.webp',0),(110,'سالت ویگاد دانگور حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'ang.webp','ang.webp',0),(111,'سالت ویگاد انگور یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'angy.jpeg','angy.jpeg',0),(112,'سالت ویگاد کیک صورتی حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'ks.webp','ks.webp',0),(113,'سالت ویگاد پاستیل هندوانه حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'ph.jpeg','ph.jpeg',0),(114,'سالت ویگاد آدامس بادکنکی انگور یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'aay.webp','aay.webp',0),(115,'سالت ویگاد آدامس بادکنکی هندوانه یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'ahy.webp','ahy.webp',0),(116,'سالت ویگاد توت فرنگی سیب یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'sty.webp','sty.webp',0),(117,'سالت ویگاد بلوبری تمشک یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'bty.jpeg','bty.jpeg',0),(118,'سالت ویگاد هلو انبه یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'hay.webp','hay.webp',0),(119,'سالت ویگاد میوه های استوایی یخ حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'tero.jpeg','tero.jpeg',0),(120,'سالت ویگاد پیناکولادا(ککتل استوایی) حجم 30 میل نیکوتین 25-50','','','','','',1390000,100,10,'pin.jpg','pin.jpg',0),(121,'سالت رایپ ویپ وی سی تی (وانیل تنباکو کاستارد) حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'vct.webp','vct.webp',0),(122,'سالت رایپ ویپ انبه حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'anb.jpeg','anb.jpeg',0),(123,'سالت رایپ ویپ سیگار برگ و ادویه حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'wgt.webp','wgt.webp',0),(124,'سالت ریپ ویپ هندوانه یخ حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'h.webp','h.webp',0),(125,'سالت رایپ ویپ طالبی یخ حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'melon.jpeg','moelon.jpeg',1),(126,'سالت رایپ ویپ طالبی یخ حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'melon.jpeg','moelon.jpeg',0),(127,'سالت رایپ ویپ توت فرنگی یخ حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'tot.jpeg','tot.jpeg',0),(128,'سالت رایپ ویپ وانیل تنباکو کاستارد و بادام حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'sa.webp','sa.webp',0),(129,'سالت رایپ ویپ آناناس یخ حجم 30 میل نیکوتین 30-50','','','','','',139000,100,10,'ay1.jpeg','ay1.jpeg',0),(130,'سالت رایپ ویپ تنباکو سیب حجم 30 میل نیکوتین 30-50','','','','','',1390000,100,10,'at.webp','at.webp',0);
/*!40000 ALTER TABLE `salt_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sell`
--

DROP TABLE IF EXISTS `sell`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sell` (
  `sell_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_code` varchar(40) COLLATE utf16_persian_ci NOT NULL DEFAULT '',
  `user_id` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `product_id` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `miz` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `address_id` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `tedad` int(3) NOT NULL DEFAULT 1,
  `unit_price` int(11) NOT NULL DEFAULT 0,
  `line_total` int(11) NOT NULL DEFAULT 0,
  `post` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `shipping_cost` int(11) NOT NULL DEFAULT 0,
  `vazeyat` varchar(20) COLLATE utf16_persian_ci NOT NULL DEFAULT 'در انتظار پرداخت',
  `sell_date` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `choice` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  PRIMARY KEY (`sell_id`),
  KEY `idx_sell_user_status` (`user_id`,`vazeyat`),
  KEY `idx_sell_order_code` (`order_code`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sell`
--

LOCK TABLES `sell` WRITE;
/*!40000 ALTER TABLE `sell` DISABLE KEYS */;
INSERT INTO `sell` VALUES (36,'','1','14','pods_products','20',1,0,0,'snap',0,'لغو شده','۱۴۰۵/۰۱/۲۵',''),(37,'','1','17','pods_products','1',2,0,0,'snap',0,'پرداخت شده','۱۴۰۵/۰۱/۲۵',''),(42,'AA-261129-7D3220','1','14','pods_products','21',1,1320000,1320000,'pishtaz',70000,'پرداخت شده','1404/01/01',''),(43,'AA-261201-17C1A4','1','16','pods_products','1',1,950000,950000,'defult',60000,'لغو شده','۱۴۰۵/۰۹/۱۰','black'),(44,'AA-261201-644A30','1','16','pods_products','1',1,950000,950000,'defult',60000,'لغو شده','۱۴۰۵/۰۹/۱۰','black'),(45,'AA-261202-B1B9FB','1','16','pods_products','1',1,950000,950000,'defult',60000,'لغو شده','۱۴۰۵/۰۹/۱۱','black'),(46,'AA-261202-FE9929','1','16','pods_products','1',1,950000,950000,'defult',60000,'لغو شده','۱۴۰۵/۰۹/۱۱','black'),(47,'AA-261230-58461C','1','16','pods_products','1',1,5681000,5681000,'defult',60000,'لغو شده','۱۴۰۵/۱۰/۰۹','');
/*!40000 ALTER TABLE `sell` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `email` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `pass` int(20) NOT NULL,
  `phonenumber` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `date` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'یزدان مهربان','yazdanm1384@gmail.co',12345,'09120494740','1384/8/11'),(21,'الهام صداقتی','elham.sedaghati@gmai',54321,'09128404038','1359/4/8'),(25,'مهدی مهربان','yazdanm1384@gmail.co',0,'09123708026','1384/8/11'),(28,'yazdan mehraban','yazdanm1384@gmail.co',12345,'09003840811','1384/8/11'),(30,'محمد جواد','yazdanm1384@gmail.co',0,'09040494740','1384/8/11');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vape_products`
--

DROP TABLE IF EXISTS `vape_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vape_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `brand` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `model` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `wat` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `makhzan` varchar(20) COLLATE utf16_persian_ci NOT NULL,
  `price` int(20) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `%` int(20) NOT NULL,
  `image` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `image2` varchar(100) COLLATE utf16_persian_ci NOT NULL,
  `del` int(2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vape_products`
--

LOCK TABLES `vape_products` WRITE;
/*!40000 ALTER TABLE `vape_products` DISABLE KEYS */;
INSERT INTO `vape_products` VALUES (1,'1','','','','',1000000,100,12,'5.png','5.png',1),(2,'1','','','','',1000000,100,12,'5.png','5.png',1),(3,'1','','','','',1000000,100,12,'5.png','5.png',1),(4,'1','','','','',1000000,100,12,'5.png','5.png',1),(5,'ایکاس ایلوما استاندارد','I QOS','ایلوما استاندارد','','',14800000,100,0,'images (3).jpg','images (3).jpg',1),(6,'ایکاس ایلوما ای استاندارد','I QOS','ایلوما ای استاندارد','','',16800000,100,0,'images (4).jpg','images (4).jpg',0),(7,'ایکاس ایلوما ای پرایم استاندارد','I QOS','ایلوما ای پرایم استا','','',20900000,100,0,'images (5).jpg','images (5).jpg',0),(8,'ویپ B60','geekvape','B60','دارد','6میل',7780000,100,5,'b60.jpg','b60.jpg',0),(9,'پاد ماد اورسا مینی','lost vape','ursa mini','دارد','4ml',4990000,100,5,'ursa mini.jpg','ursa mini.jpg',0),(10,'ویپ  Z 200','geekvape','Z200','','',11980000,100,5,'z200.jpg','z200.jpg',0);
/*!40000 ALTER TABLE `vape_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'amiraccessori'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-30  1:34:19
