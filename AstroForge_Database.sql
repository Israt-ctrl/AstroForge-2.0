-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: asteroid_mining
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
-- Table structure for table `asteroid_classes`
--

DROP TABLE IF EXISTS `asteroid_classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asteroid_classes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `class_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `class_name` (`class_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `asteroid_classes`
--

LOCK TABLES `asteroid_classes` WRITE;
/*!40000 ALTER TABLE `asteroid_classes` DISABLE KEYS */;
INSERT INTO `asteroid_classes` VALUES (1,'Apollo','Near-Earth asteroid orbits which cross Earths orbit.'),(2,'Aten','Near-Earth asteroid orbits similar to Earth.'),(3,'Amor','Near-Earth asteroid orbits strictly outside Earths orbit.'),(4,'Atira','Near-Earth asteroid orbits strictly inside Earths orbit.');
/*!40000 ALTER TABLE `asteroid_classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `asteroids`
--

DROP TABLE IF EXISTS `asteroids`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asteroids` (
  `id` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `absolute_magnitude_h` float DEFAULT NULL,
  `estimated_diameter_min_km` float DEFAULT NULL,
  `estimated_diameter_max_km` float DEFAULT NULL,
  `is_potentially_hazardous` tinyint(1) DEFAULT NULL,
  `mass_kg` double DEFAULT NULL,
  `spectral_type_id` int(11) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `nasa_jpl_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `spectral_type_id` (`spectral_type_id`),
  KEY `class_id` (`class_id`),
  KEY `idx_asteroids_filtering` (`is_potentially_hazardous`,`spectral_type_id`),
  CONSTRAINT `asteroids_ibfk_1` FOREIGN KEY (`spectral_type_id`) REFERENCES `spectral_types` (`id`),
  CONSTRAINT `asteroids_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `asteroid_classes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `asteroids`
--

LOCK TABLES `asteroids` WRITE;
/*!40000 ALTER TABLE `asteroids` DISABLE KEYS */;
INSERT INTO `asteroids` VALUES ('2001981','1981 Midas',15.2,2.4,5.3,1,5000000000000,2,1,'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=2001981'),('2003200','3200 Phaethon',14.6,3.1,7,1,8500000000000,1,1,'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=2003200'),('200433','433 Eros',11.16,16.8,37.6,0,70000000000000,2,3,'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=200433'),('20101955','Bennu',23.2,0.4,0.5,1,73000000000,1,1,'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=20101955'),('2014159','14159',18.1,1.2,2.5,0,1200000000000,3,3,'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=2014159'),('20162173','Ryugu',19.2,0.8,1,1,450000000000,1,1,'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=20162173');
/*!40000 ALTER TABLE `asteroids` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `feasibility_scores`
--

DROP TABLE IF EXISTS `feasibility_scores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feasibility_scores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `asteroid_id` varchar(50) NOT NULL,
  `score_date` date NOT NULL,
  `delta_v_kms` float DEFAULT NULL,
  `resource_value_usd` double DEFAULT NULL,
  `roi_score` float DEFAULT NULL,
  `feasibility_tier` enum('excellent','good','marginal','poor') DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asteroid_id` (`asteroid_id`),
  KEY `idx_feasibility_ranking` (`score_date`,`roi_score`),
  CONSTRAINT `feasibility_scores_ibfk_1` FOREIGN KEY (`asteroid_id`) REFERENCES `asteroids` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feasibility_scores`
--

LOCK TABLES `feasibility_scores` WRITE;
/*!40000 ALTER TABLE `feasibility_scores` DISABLE KEYS */;
INSERT INTO `feasibility_scores` VALUES (1,'2001981','2026-04-19',0.0255,8578000242069.363,100,'excellent'),(2,'2003200','2026-04-19',0.1785,2654890053987.503,100,'excellent'),(3,'200433','2026-04-19',1.2665,167227201738774.75,100,'excellent'),(4,'20101955','2026-04-19',0.0255,19753799686.717987,100,'excellent'),(5,'2014159','2026-04-19',1.53,24162719517202.375,100,'excellent'),(6,'20162173','2026-04-19',0.0051,180747006343.49136,100,'excellent'),(8,'2001981','2026-04-20',0.0255,8578000242069.363,100,'excellent'),(9,'2003200','2026-04-20',0.1785,2654890053987.503,100,'excellent'),(10,'200433','2026-04-20',1.2665,167227201738774.75,100,'excellent'),(11,'20101955','2026-04-20',0.0255,19753799686.717987,100,'excellent'),(12,'2014159','2026-04-20',1.53,24162719517202.375,100,'excellent'),(13,'20162173','2026-04-20',0.0051,180747006343.49136,100,'excellent');
/*!40000 ALTER TABLE `feasibility_scores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mineral_composition`
--

DROP TABLE IF EXISTS `mineral_composition`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mineral_composition` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `asteroid_id` varchar(50) NOT NULL,
  `mineral_name` varchar(100) NOT NULL,
  `estimated_pct` float NOT NULL,
  `value_per_tonne_usd` decimal(15,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_mineral_asteroid` (`asteroid_id`),
  CONSTRAINT `mineral_composition_ibfk_1` FOREIGN KEY (`asteroid_id`) REFERENCES `asteroids` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mineral_composition`
--

LOCK TABLES `mineral_composition` WRITE;
/*!40000 ALTER TABLE `mineral_composition` DISABLE KEYS */;
INSERT INTO `mineral_composition` VALUES (1,'2001981','Iron',14.5,80.00),(2,'2001981','Nickel',2.8,18000.00),(3,'2001981','Platinum',0.004,30000000.00),(4,'2003200','Water Ice',22.1,500.00),(5,'2003200','Iron',4.8,80.00),(6,'2003200','Nickel',1.1,18000.00),(7,'200433','Iron',16.2,80.00),(8,'200433','Nickel',3.2,18000.00),(9,'200433','Platinum',0.006,30000000.00),(10,'20162173','Water Ice',19.5,500.00),(11,'20162173','Iron',5.2,80.00),(12,'20162173','Platinum',0.001,30000000.00),(13,'20101955','Water Ice',21,500.00),(14,'20101955','Iron',4.5,80.00),(15,'20101955','Nickel',0.9,18000.00),(16,'2014159','Iron',82,80.00),(17,'2014159','Nickel',11.5,18000.00),(18,'2014159','Platinum',0.06,30000000.00);
/*!40000 ALTER TABLE `mineral_composition` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orbital_data`
--

DROP TABLE IF EXISTS `orbital_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orbital_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `asteroid_id` varchar(50) NOT NULL,
  `min_orbit_dist_au` float DEFAULT NULL,
  `semi_major_axis_au` float DEFAULT NULL,
  `eccentricity` float DEFAULT NULL,
  `inclination_deg` float DEFAULT NULL,
  `orbital_period_days` float DEFAULT NULL,
  `perihelion_dist_au` float DEFAULT NULL,
  `aphelion_dist_au` float DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `asteroid_id` (`asteroid_id`),
  KEY `idx_orbital_dist` (`min_orbit_dist_au`),
  CONSTRAINT `orbital_data_ibfk_1` FOREIGN KEY (`asteroid_id`) REFERENCES `asteroids` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orbital_data`
--

LOCK TABLES `orbital_data` WRITE;
/*!40000 ALTER TABLE `orbital_data` DISABLE KEYS */;
INSERT INTO `orbital_data` VALUES (1,'2001981',0.003,1.77,0.65,39.8,864.2,0.62,2.9),(2,'2003200',0.021,1.27,0.89,22.2,523.5,0.14,2.4),(3,'200433',0.149,1.45,0.22,10.8,643.2,1.13,1.78),(4,'20162173',0.0006,1.18,0.19,5.8,473.8,0.96,1.41),(5,'20101955',0.003,1.12,0.2,6,436.6,0.89,1.35),(6,'2014159',0.18,2.1,0.15,12.1,1100.5,1.8,2.4);
/*!40000 ALTER TABLE `orbital_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `researcher_notes`
--

DROP TABLE IF EXISTS `researcher_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `researcher_notes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `asteroid_id` varchar(50) NOT NULL,
  `researcher_name` varchar(100) NOT NULL,
  `note_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `asteroid_id` (`asteroid_id`),
  CONSTRAINT `researcher_notes_ibfk_1` FOREIGN KEY (`asteroid_id`) REFERENCES `asteroids` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `researcher_notes`
--

LOCK TABLES `researcher_notes` WRITE;
/*!40000 ALTER TABLE `researcher_notes` DISABLE KEYS */;
INSERT INTO `researcher_notes` VALUES (1,'200433','sadia','targeted','2026-04-19 16:41:02');
/*!40000 ALTER TABLE `researcher_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spectral_types`
--

DROP TABLE IF EXISTS `spectral_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `spectral_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_code` varchar(10) NOT NULL,
  `description` text DEFAULT NULL,
  `base_water_ice_pct` float DEFAULT 0,
  `base_iron_pct` float DEFAULT 0,
  `base_nickel_pct` float DEFAULT 0,
  `base_platinum_pct` float DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_code` (`type_code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spectral_types`
--

LOCK TABLES `spectral_types` WRITE;
/*!40000 ALTER TABLE `spectral_types` DISABLE KEYS */;
INSERT INTO `spectral_types` VALUES (1,'C','Carbonaceous: Dark, carbon-rich objects. Most common.',20,5,1,0.001),(2,'S','Silicaceous: Stony objects composed of silicates and some nickel-iron.',1,15,3,0.005),(3,'M','Metallic: Mostly nickel-iron. High economic value targets.',0,85,10,0.05);
/*!40000 ALTER TABLE `spectral_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_history`
--

DROP TABLE IF EXISTS `user_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `action_type` varchar(50) NOT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `user_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_history`
--

LOCK TABLES `user_history` WRITE;
/*!40000 ALTER TABLE `user_history` DISABLE KEYS */;
INSERT INTO `user_history` VALUES (1,1,'Login','User authenticated successfully.','2026-04-19 16:57:21'),(2,1,'View Dashboard','User viewed the Mission Control Dashboard.','2026-04-19 16:57:21'),(3,1,'View Dashboard','User viewed the Mission Control Dashboard.','2026-04-19 16:59:24'),(4,1,'View Catalog','Viewed the asteroid catalog.','2026-04-19 17:00:10'),(5,1,'View Ranker','Viewed the Feasibility Ranker.','2026-04-19 17:00:45'),(6,1,'View Resource Map','Viewed the global resource map.','2026-04-19 17:00:49'),(7,1,'View Resource Map','Viewed the global resource map.','2026-04-19 17:02:18'),(8,1,'View Catalog','Viewed the asteroid catalog.','2026-04-19 17:02:23'),(9,1,'View Ranker','Viewed the Feasibility Ranker.','2026-04-19 17:02:26'),(10,1,'View Ranker','Viewed the Feasibility Ranker.','2026-04-19 17:03:02'),(11,1,'View Ranker','Viewed the Feasibility Ranker.','2026-04-19 17:03:08'),(12,1,'View Resource Map','Viewed the global resource map.','2026-04-19 17:03:10'),(13,1,'View Dashboard','User viewed the Mission Control Dashboard.','2026-04-19 17:03:13'),(14,1,'View Catalog','Viewed the asteroid catalog.','2026-04-19 17:03:17'),(15,1,'View Ranker','Viewed the Feasibility Ranker.','2026-04-19 17:03:21'),(16,1,'View Resource Map','Viewed the global resource map.','2026-04-19 17:03:26'),(17,1,'Logout','User ended session.','2026-04-19 17:07:06');
/*!40000 ALTER TABLE `user_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'megatron','$2y$10$nxD5kPUQs51swm4G4Vfmc.9/oL2Fhw6gR4RYyI1eaqouUp/hYZjPm','2026-04-19 16:57:12');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-20  2:38:02
