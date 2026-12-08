-- =====================================================================
-- University Event Portal - full database (structure + sample data)
--
-- Import this one file to get a working database:
--   phpMyAdmin > Import > choose uep_db.sql, or
--   mysql -u root -p < database/uep_db.sql
--
-- It already includes every change from database/migrations (01 to 12).
-- All sample accounts use the password  Test@1234  (see README.md).
-- =====================================================================

-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: uep_db
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `uep_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `uep_db` /*!40100 DEFAULT CHARACTER SET utf8mb3 */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `uep_db`;

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_log` (
  `activity_id` int NOT NULL AUTO_INCREMENT,
  `actor_email` varchar(100) NOT NULL,
  `actor_name` varchar(100) NOT NULL,
  `action` varchar(100) NOT NULL COMMENT 'For example Created event',
  `target` varchar(150) NOT NULL COMMENT 'What it was done to, for example the event name',
  `icon` varchar(30) NOT NULL DEFAULT 'info',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`activity_id`),
  KEY `activity_time_idx` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` VALUES (1,'admin@uep.test','Nimal Rathnayake (Tech Admin)','Created event','Startup Pitch Night','calendar','2026-12-06 16:34:27'),(2,'admin@uep.test','Nimal Rathnayake (Tech Admin)','Approved sponsorship','TechNova 2026 Innovation Expo','briefcase','2026-11-21 08:10:00'),(3,'admin2@uep.test','Chamari Dissanayake (FMS Admin)','Rejected sponsorship','Kadapatha Film Night','briefcase','2026-12-02 09:30:00'),(4,'admin@uep.test','Nimal Rathnayake (Tech Admin)','Invited staff','AI Research Symposium','mail','2026-12-06 16:34:27'),(5,'superadmin@uep.test','Prof. Sunil Wijesinghe','Approved sponsor account','sponsor2@uep.test','check-circle','2026-12-03 16:34:27');
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `email` varchar(100) NOT NULL,
  `name` varchar(45) NOT NULL,
  `organising_unit` varchar(80) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `verification_code` varchar(6) DEFAULT NULL,
  `otp_expires_at` datetime DEFAULT NULL,
  `user_role_id` int NOT NULL,
  `is_active` tinyint NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`email`),
  KEY `fk_admin_user_role1_idx` (`user_role_id`),
  CONSTRAINT `fk_admin_user_role1` FOREIGN KEY (`user_role_id`) REFERENCES `user_role` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES ('admin2@uep.test','Chamari Dissanayake (FMS Admin)','Faculty of Management','$2y$10$v4fq12q686SlMLShLviDje4MmYu26m2L7ZJTTw0ZLDLGgAGm0jeL.',NULL,NULL,6,1,'2025-08-01 09:00:00'),('admin@uep.test','Nimal Rathnayake (Tech Admin)','Faculty of Technology','$2y$10$t7de7/urCw8zjnSINagChe.bDb20oz12owq8ooX4Al/PjOQh1zwXK',NULL,NULL,6,1,'2025-08-01 09:00:00'),('superadmin@uep.test','Prof. Sunil Wijesinghe','All units (Super Admin)','$2y$10$LTk4zSnHi9xSFxmxiyt0/.C/BQN7AP9L2jlfii3XUKKqbF/tH2YfC',NULL,NULL,7,1,'2025-08-01 09:00:00');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `announcement`
--

DROP TABLE IF EXISTS `announcement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcement` (
  `announcement_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `body` varchar(3000) NOT NULL,
  `category` varchar(40) NOT NULL DEFAULT 'General',
  `audience` varchar(20) NOT NULL DEFAULT 'everyone' COMMENT 'everyone, students or staff',
  `is_draft` tinyint NOT NULL DEFAULT '0',
  `image_path` varchar(250) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL COMMENT 'Email of the admin who posted it',
  `published_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`announcement_id`),
  KEY `fk_announcement_admin1_idx` (`created_by`),
  CONSTRAINT `fk_announcement_admin1` FOREIGN KEY (`created_by`) REFERENCES `admin` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcement`
--

LOCK TABLES `announcement` WRITE;
/*!40000 ALTER TABLE `announcement` DISABLE KEYS */;
INSERT INTO `announcement` VALUES (1,'Semester II exam timetable released','The Semester II examination timetables for all faculties are now available on the LMS. Check your faculty notice board for venue changes.','Academic','everyone',0,NULL,'admin@uep.test','2026-12-07 09:00:00'),(2,'Library open until 10 PM during exams','From 10 December to 10 January the Main Library will stay open until 10 PM on weekdays to support exam preparation.','Administrative','everyone',0,NULL,'admin2@uep.test','2026-12-05 14:30:00'),(3,'Call for volunteers: TechNova 2026','The organising committee needs 40 student volunteers for registration, stalls and guiding visitors. Volunteers get a certificate and a T-shirt.','Events','everyone',0,'assets/Annoucements/am1.png','admin@uep.test','2026-12-02 10:00:00'),(4,'Shuttle service for Mihintale campus events','A free shuttle runs from Anuradhapura New Town to the Mihintale premises every 30 minutes on event days, starting at 7:00 AM.','General','everyone',0,NULL,'admin2@uep.test','2026-11-28 08:15:00'),(5,'Results of the Poster Design Competition','Congratulations to the winners of this year\'s Poster Design Competition. Winning posters are on display in the FSSH Art Studio and in the gallery.','General','everyone',0,NULL,'admin@uep.test','2026-11-10 16:00:00'),(6,'Sports Council elections','Nominations for the 2027 Sports Council close on 20 December. Forms are available at the Physical Education Unit.','General','everyone',0,NULL,'admin2@uep.test','2026-11-05 11:00:00'),(7,'Convocation 2027 registration','Registration for graduands opens next month. Please check your faculty notice board for the documents you need.','Academic','students',0,NULL,'admin@uep.test','2026-12-18 16:34:27'),(8,'Hostel maintenance week','Water will be off in Block C from 9 AM to 1 PM during maintenance week.','Administrative','everyone',1,NULL,'admin@uep.test','2026-12-08 16:34:27');
/*!40000 ALTER TABLE `announcement` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `approval_status`
--

DROP TABLE IF EXISTS `approval_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `approval_status` (
  `approval_status_id` int NOT NULL AUTO_INCREMENT,
  `approval_status_name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`approval_status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `approval_status`
--

LOCK TABLES `approval_status` WRITE;
/*!40000 ALTER TABLE `approval_status` DISABLE KEYS */;
INSERT INTO `approval_status` VALUES (1,'pending'),(2,'approved'),(3,'rejected'),(4,'withdrawn'),(5,'draft');
/*!40000 ALTER TABLE `approval_status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_with_admin`
--

DROP TABLE IF EXISTS `chat_with_admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_with_admin` (
  `user_email` varchar(100) NOT NULL,
  `admin_admin_email` varchar(100) NOT NULL,
  `chat_id` int NOT NULL AUTO_INCREMENT,
  `sponsorship_id` int DEFAULT NULL,
  `sender` varchar(45) NOT NULL,
  `reciver` varchar(45) NOT NULL,
  `message` varchar(1000) NOT NULL,
  `datetime` datetime NOT NULL,
  `is_read` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`chat_id`),
  KEY `fk_user_has_admin_admin1_idx` (`admin_admin_email`),
  KEY `fk_user_has_admin_user1_idx` (`user_email`),
  KEY `fk_chat_sponsorship_idx` (`sponsorship_id`),
  CONSTRAINT `fk_chat_sponsorship` FOREIGN KEY (`sponsorship_id`) REFERENCES `sponsorship` (`sponsorship_id`),
  CONSTRAINT `fk_user_has_admin_admin1` FOREIGN KEY (`admin_admin_email`) REFERENCES `admin` (`email`),
  CONSTRAINT `fk_user_has_admin_user1` FOREIGN KEY (`user_email`) REFERENCES `user` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_with_admin`
--

LOCK TABLES `chat_with_admin` WRITE;
/*!40000 ALTER TABLE `chat_with_admin` DISABLE KEYS */;
INSERT INTO `chat_with_admin` VALUES ('sponsor@uep.test','admin@uep.test',1,1,'sponsor','admin','Hello, we would like to sponsor TechNova 2026. What packages are available?','2026-11-18 09:00:00',1),('sponsor@uep.test','admin@uep.test',2,1,'admin','sponsor','Thank you! We offer Gold, Silver and Bronze packages. I will send the details.','2026-11-18 09:20:00',1),('sponsor@uep.test','admin@uep.test',3,1,'sponsor','admin','Great, we have submitted a Gold sponsorship request.','2026-11-20 10:35:00',1),('sponsor@uep.test','admin@uep.test',4,1,'admin','sponsor','Your request has been approved. Welcome aboard!','2026-11-21 08:10:00',1),('sponsor2@uep.test','admin2@uep.test',5,3,'sponsor','admin','Can we place a stall at the cricket encounter?','2026-12-03 09:05:00',1),('sponsor2@uep.test','admin2@uep.test',6,3,'admin','sponsor','Yes, near the pavilion. Your request is under review.','2026-12-03 11:30:00',1),('sponsor@uep.test','admin@uep.test',7,7,'admin','sponsor','Thanks for the proposal! Could you also cover refreshments for the players?','2026-12-06 16:26:34',1),('sponsor@uep.test','admin@uep.test',8,7,'sponsor','admin','Yes, we can add refreshments for about 80 players.','2026-12-06 19:26:34',1),('sponsor@uep.test','admin@uep.test',9,7,'admin','sponsor','Great, I will take it to the committee this week.','2026-12-07 16:26:34',1);
/*!40000 ALTER TABLE `chat_with_admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `department`
--

DROP TABLE IF EXISTS `department`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `department` (
  `department_id` int NOT NULL,
  `department_name` varchar(45) NOT NULL,
  `short_name` varchar(10) DEFAULT NULL,
  `degree_programme` varchar(150) DEFAULT NULL,
  `faculty` int NOT NULL,
  PRIMARY KEY (`department_id`),
  KEY `fk_department_faculty_idx` (`faculty`),
  CONSTRAINT `fk_department_faculty` FOREIGN KEY (`faculty`) REFERENCES `faculty` (`faculty_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `department`
--

LOCK TABLES `department` WRITE;
/*!40000 ALTER TABLE `department` DISABLE KEYS */;
INSERT INTO `department` VALUES (1,'information & communication technology','ICT','Bachelor of Information and Communication Technology Honours',1),(2,'electrical & electronic technology','EET','Bachelor of Engineering Technology Honours in Electrical and Electronic Technology',1),(3,'materials technology','MTT','Bachelor of Engineering Technology Honours in Materials Technology',1),(4,'bioprocess technology','BPT','Bachelor of Biosystems Technology Honours in Bioprocess Technology',1),(5,'food technology','FDT','Bachelor of Biosystems Technology Honours in Food Technology',1),(6,'physical sciences',NULL,NULL,2),(7,'biological sciences',NULL,NULL,2),(8,'chemical sciences',NULL,NULL,2),(9,'computing',NULL,NULL,2),(10,'health promotion',NULL,NULL,2),(11,'archaeology and heritage management',NULL,NULL,3),(12,'english language teaching',NULL,NULL,3),(13,'Social Sciences',NULL,NULL,3),(14,'languages',NULL,NULL,3),(15,'humanities',NULL,NULL,3),(16,'environmental management',NULL,NULL,3),(17,'economics',NULL,NULL,3),(18,'information technology',NULL,NULL,3),(19,'accountancy and finance',NULL,NULL,4),(20,'human resource management',NULL,NULL,4),(21,'tourism and hospitality management',NULL,NULL,4),(22,'marketing management',NULL,NULL,4),(23,'business management',NULL,NULL,4),(24,'information systems',NULL,NULL,4),(25,'anatomy',NULL,NULL,5),(26,'biochemistry',NULL,NULL,5),(27,'community medicine',NULL,NULL,5),(28,'family medicine',NULL,NULL,5),(29,'forensic medicine',NULL,NULL,5),(30,'gynaecology and obstetrics',NULL,NULL,5),(31,'medical education',NULL,NULL,5),(32,'medicine',NULL,NULL,5),(33,'microbiology',NULL,NULL,5),(34,'pathology',NULL,NULL,5),(35,'Paediatrics',NULL,NULL,5),(36,'parasitology',NULL,NULL,5),(37,'pharmacology',NULL,NULL,5),(38,'physiology',NULL,NULL,5),(39,'psychiatry',NULL,NULL,5),(40,'radiology & anesthesiology',NULL,NULL,5),(41,'surgery',NULL,NULL,5),(42,'Agricultural Engineering',NULL,NULL,6),(43,'Soil Science',NULL,NULL,6),(44,'Agricultural Systems',NULL,NULL,6),(45,'Animal and Food Sciences',NULL,NULL,6),(46,'Plant Sciences',NULL,NULL,6);
/*!40000 ALTER TABLE `department` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event`
--

DROP TABLE IF EXISTS `event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event` (
  `event_id` int NOT NULL AUTO_INCREMENT,
  `event_name` varchar(120) NOT NULL,
  `event_description` varchar(2000) NOT NULL,
  `event_time` varchar(45) NOT NULL,
  `end_time` varchar(45) DEFAULT NULL,
  `event_venue` varchar(120) NOT NULL,
  `event_payment_status` int NOT NULL,
  `event_participation_eligibilty` int NOT NULL,
  `event_happening_status` int NOT NULL,
  `category_id` int NOT NULL,
  `event_date` date NOT NULL,
  `event_image_id` int NOT NULL DEFAULT '1',
  `faculty_id` int DEFAULT NULL COMMENT 'Faculty that organises the event',
  `department_id` int DEFAULT NULL COMMENT 'Department that organises the event',
  `capacity` int DEFAULT NULL COMMENT 'Maximum participants, NULL = no limit',
  `registration_deadline` date DEFAULT NULL COMMENT 'Last day to register, NULL = event day',
  `ticket_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Price for paid events (LKR)',
  `budget_goal` decimal(12,2) DEFAULT NULL COMMENT 'Sponsorship money the event needs (LKR)',
  `is_published` tinyint NOT NULL DEFAULT '1',
  `created_by` varchar(100) DEFAULT NULL COMMENT 'Email of the admin who created it',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`event_id`),
  KEY `fk_event_event_type1_idx` (`event_payment_status`),
  KEY `fk_event_event_participation_eligibilty1_idx` (`event_participation_eligibilty`),
  KEY `fk_event_event_happening_status1_idx` (`event_happening_status`),
  KEY `fk_event_event_categories1_idx` (`category_id`),
  KEY `fk_event_event_image1_idx` (`event_image_id`),
  KEY `fk_event_faculty1_idx` (`faculty_id`),
  KEY `fk_event_department1_idx` (`department_id`),
  CONSTRAINT `fk_event_department1` FOREIGN KEY (`department_id`) REFERENCES `department` (`department_id`),
  CONSTRAINT `fk_event_event_categories1` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`category_id`),
  CONSTRAINT `fk_event_event_happening_status1` FOREIGN KEY (`event_happening_status`) REFERENCES `event_happening_status` (`event_happening_status_id`),
  CONSTRAINT `fk_event_event_image1` FOREIGN KEY (`event_image_id`) REFERENCES `event_image` (`event_image_id`),
  CONSTRAINT `fk_event_event_participation_eligibilty1` FOREIGN KEY (`event_participation_eligibilty`) REFERENCES `event_participation_eligibilty` (`event_participation_eligibilty_id`),
  CONSTRAINT `fk_event_event_type1` FOREIGN KEY (`event_payment_status`) REFERENCES `event_payment_status` (`event_payment_status_id`),
  CONSTRAINT `fk_event_faculty1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event`
--

LOCK TABLES `event` WRITE;
/*!40000 ALTER TABLE `event` DISABLE KEYS */;
INSERT INTO `event` VALUES (1,'TechNova 2026 Innovation Expo','Annual exhibition of final-year student projects from the Faculty of Technology, open to industry partners and the public.','09:00','16:00','Faculty of Technology, Mihintale',1,1,1,1,'2026-12-20',6,1,1,400,'2026-12-18',0.00,400000.00,1,'admin@uep.test','2026-12-08 15:50:11'),(2,'RUSL Robotics Challenge Final','Final round of the inter-faculty line-following and sumo robot competition organised by the ICT department.','09:30','16:00','FoT Main Auditorium',1,1,1,2,'2026-12-15',7,1,2,150,'2026-12-13',0.00,150000.00,1,'admin@uep.test','2026-12-08 15:50:11'),(3,'AI Research Symposium','Research presentations on machine learning in agriculture, healthcare and NLP for Sinhala and Tamil.','13:30','16:30','FoT Lecture Hall 01',1,2,1,1,'2027-01-10',2,1,1,120,'2027-01-08',0.00,NULL,1,'admin@uep.test','2026-12-08 15:50:11'),(4,'Career Skills Workshop','CV writing, LinkedIn and mock interviews with HR leaders from Colombo IT companies. Faculty students only.','10:00','13:00','Career Guidance Unit, Mihintale',1,2,2,1,'2026-12-08',3,1,NULL,60,'2026-12-07',0.00,NULL,1,'admin2@uep.test','2026-12-08 15:50:11'),(5,'Inter-Faculty Cricket Encounter','Softball cricket tournament between the six faculties of Rajarata University.','08:00',NULL,'University Grounds, Mihintale',1,1,1,3,'2027-01-24',5,NULL,NULL,500,NULL,0.00,120000.00,1,'admin2@uep.test','2026-12-08 15:50:11'),(6,'Annual Library Book Fair','Book sale and exchange with publishers from Colombo and Kandy. Entrance ticket includes a discount voucher.','10:00',NULL,'Main Library, Mihintale',2,1,3,1,'2026-11-18',4,NULL,NULL,300,NULL,200.00,NULL,1,'admin2@uep.test','2026-12-08 15:50:11'),(7,'Rajarata Research Week','Week-long showcase of postgraduate and staff research across all faculties.','09:00',NULL,'Faculty of Applied Sciences',1,1,3,1,'2026-10-12',8,2,NULL,250,NULL,0.00,NULL,1,'admin@uep.test','2026-12-08 15:50:11'),(8,'Poster Design Competition','Digital poster competition on the theme Sustainable Rajarata. Winners displayed at the convocation.','14:00',NULL,'FSSH Art Studio',1,2,3,5,'2026-11-02',9,3,NULL,80,NULL,0.00,NULL,1,'admin2@uep.test','2026-12-08 15:50:11'),(9,'Esports Valorant Cup','Five-a-side Valorant tournament for registered university teams. Entry fee per player.','15:00',NULL,'FoT Computer Lab 03',2,2,1,4,'2027-02-07',14,1,1,64,'2027-02-01',500.00,100000.00,1,'admin@uep.test','2026-12-08 15:50:11'),(10,'Kadapatha Film Night','Screening and review of award-winning Sri Lankan short films with a Q&A with the directors.','18:30',NULL,'Open Air Theatre, Mihintale',2,1,1,2,'2026-12-27',13,NULL,NULL,2,'2026-12-26',300.00,80000.00,1,'admin2@uep.test','2026-12-08 15:50:11'),(11,'Data Science Bootcamp','Two-day hands-on bootcamp on Python, pandas and dashboards. Laptops required.','09:00',NULL,'FoT Computer Lab 01',2,2,3,1,'2026-09-20',10,1,1,40,NULL,1500.00,NULL,1,'admin@uep.test','2026-12-08 15:50:11'),(12,'Vesak Lantern Exhibition','Display of handmade Vesak lanterns by student societies.','19:00',NULL,'Faculty of Management Premises',1,1,3,5,'2026-05-23',15,4,NULL,NULL,NULL,0.00,NULL,1,'admin2@uep.test','2026-12-08 15:50:11'),(13,'Food Technology Expo','Product launches and tasting stalls by Food Technology undergraduates.','10:00','16:00','FoT Food Processing Lab',1,1,1,1,'2027-03-05',11,1,5,200,'2027-03-01',0.00,NULL,1,'admin@uep.test','2026-12-08 15:50:11'),(14,'Faculty Sports Meet 2026','Track and field events for all faculty students with medals for winners.','07:30',NULL,'University Grounds, Mihintale',1,2,3,3,'2026-08-15',16,NULL,NULL,600,NULL,0.00,NULL,1,'admin2@uep.test','2026-12-08 15:50:11'),(15,'Startup Pitch Night','Student teams pitch their startup ideas to a panel of industry mentors. The best three teams win seed funding.','18:00','21:00','Faculty of Technology Auditorium',1,1,1,1,'2027-03-20',12,1,NULL,150,'2027-03-15',0.00,200000.00,0,'admin@uep.test','2026-12-08 16:34:27');
/*!40000 ALTER TABLE `event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_categories`
--

DROP TABLE IF EXISTS `event_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(45) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_categories`
--

LOCK TABLES `event_categories` WRITE;
/*!40000 ALTER TABLE `event_categories` DISABLE KEYS */;
INSERT INTO `event_categories` VALUES (1,'Educational'),(2,'Entertainment'),(3,'Sport'),(4,'E-Sport'),(5,'Aesthetic');
/*!40000 ALTER TABLE `event_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_feedback`
--

DROP TABLE IF EXISTS `event_feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_feedback` (
  `event_feedback_id` int NOT NULL AUTO_INCREMENT,
  `Added_datetime` datetime NOT NULL,
  `feedback_content` varchar(1000) NOT NULL,
  `rating` tinyint DEFAULT NULL,
  `visibility` varchar(10) NOT NULL DEFAULT 'public' COMMENT 'public or private',
  `Likes` int NOT NULL,
  `Dislikes` int NOT NULL,
  `event_feedbackcol` varchar(45) DEFAULT NULL,
  `approval_status` int NOT NULL,
  `event` int NOT NULL,
  `user` varchar(100) NOT NULL,
  PRIMARY KEY (`event_feedback_id`),
  KEY `fk_event_feedback_approval_status1_idx` (`approval_status`),
  KEY `fk_event_feedback_event1_idx` (`event`),
  KEY `fk_event_feedback_user1_idx` (`user`),
  CONSTRAINT `fk_event_feedback_approval_status1` FOREIGN KEY (`approval_status`) REFERENCES `approval_status` (`approval_status_id`),
  CONSTRAINT `fk_event_feedback_event1` FOREIGN KEY (`event`) REFERENCES `event` (`event_id`),
  CONSTRAINT `fk_event_feedback_user1` FOREIGN KEY (`user`) REFERENCES `user` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_feedback`
--

LOCK TABLES `event_feedback` WRITE;
/*!40000 ALTER TABLE `event_feedback` DISABLE KEYS */;
INSERT INTO `event_feedback` VALUES (1,'2026-11-19 09:12:00','Great collection of IT and engineering books at good prices. Please extend it to two days next year.',5,'public',14,1,NULL,2,6,'student@uep.test'),(2,'2026-11-19 17:40:00','Well organised, but the queue at the entrance was long.',4,'public',6,2,NULL,2,6,'external@uep.test'),(3,'2026-10-13 10:05:00','The poster sessions on smart agriculture were really inspiring.',5,'public',21,0,NULL,2,7,'ravindu.herath@uep.test'),(4,'2026-10-14 08:30:00','Sound system in the hall needs improvement.',4,'public',3,4,NULL,1,7,'anjali.silva@uep.test'),(5,'2026-11-03 12:00:00','Loved the theme. Judges gave very useful feedback.',5,'public',9,0,NULL,2,8,'sachini.fernando@uep.test'),(6,'2026-09-22 18:20:00','Bootcamp was excellent, the pandas session was the highlight!',4,'public',17,1,NULL,2,11,'ishara.madushan@uep.test'),(7,'2026-09-22 19:00:00','Too fast for beginners, please share the notebooks beforehand.',5,'public',5,3,NULL,1,11,'student@uep.test'),(8,'2026-05-24 07:45:00','Beautiful lanterns, the FoA society deserves the first prize.',4,'public',25,0,NULL,2,12,'hiruni.senanayake@uep.test'),(9,'2026-05-24 09:10:00','This event was a waste of time.',5,'public',0,7,NULL,3,12,'dilini.jayasuriya@uep.test'),(10,'2026-08-16 08:00:00','Fantastic sports meet. Congratulations to the FoT team!',4,'public',12,1,NULL,2,14,'tharindu.bandara@uep.test'),(11,'2026-12-08 12:30:00','Mock interviews were very helpful. Thank you Career Guidance Unit.',5,'public',4,0,NULL,1,4,'student@uep.test');
/*!40000 ALTER TABLE `event_feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_happening_status`
--

DROP TABLE IF EXISTS `event_happening_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_happening_status` (
  `event_happening_status_id` int NOT NULL AUTO_INCREMENT,
  `event_happening_status_name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`event_happening_status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_happening_status`
--

LOCK TABLES `event_happening_status` WRITE;
/*!40000 ALTER TABLE `event_happening_status` DISABLE KEYS */;
INSERT INTO `event_happening_status` VALUES (1,'upcoming'),(2,'ongoing'),(3,'past');
/*!40000 ALTER TABLE `event_happening_status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_image`
--

DROP TABLE IF EXISTS `event_image`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_image` (
  `event_image_id` int NOT NULL AUTO_INCREMENT,
  `event_image_path` varchar(200) NOT NULL,
  PRIMARY KEY (`event_image_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_image`
--

LOCK TABLES `event_image` WRITE;
/*!40000 ALTER TABLE `event_image` DISABLE KEYS */;
INSERT INTO `event_image` VALUES (1,'assets/Event_Images/event_img_placeholder.jpg'),(2,'assets/Uploads/EventCard/ai-research-symposium.jpg'),(3,'assets/Uploads/EventCard/career-skills-workshop.jpg'),(4,'assets/Uploads/EventCard/library-book-fair.jpg'),(5,'assets/Uploads/EventCard/cricket-encounter.jpg'),(6,'assets/Uploads/EventCard/technova-expo.jpg'),(7,'assets/Uploads/EventCard/robotics-challenge.jpg'),(8,'assets/Uploads/EventCard/research-week.jpg'),(9,'assets/Uploads/EventCard/poster-design.jpg'),(10,'assets/Uploads/EventCard/data-science-bootcamp.jpg'),(11,'assets/Uploads/EventCard/food-technology-expo.jpg'),(12,'assets/Uploads/EventCard/startup-pitch-night.jpg'),(13,'assets/Uploads/EventCard/film-night.jpg'),(14,'assets/Uploads/EventCard/esports-cup.jpg'),(15,'assets/Uploads/EventCard/vesak-lanterns.jpg'),(16,'assets/Uploads/EventCard/sports-meet.jpg');
/*!40000 ALTER TABLE `event_image` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_participation_eligibilty`
--

DROP TABLE IF EXISTS `event_participation_eligibilty`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_participation_eligibilty` (
  `event_participation_eligibilty_id` int NOT NULL AUTO_INCREMENT,
  `event_participation_eligibilty_name` varchar(45) NOT NULL,
  PRIMARY KEY (`event_participation_eligibilty_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_participation_eligibilty`
--

LOCK TABLES `event_participation_eligibilty` WRITE;
/*!40000 ALTER TABLE `event_participation_eligibilty` DISABLE KEYS */;
INSERT INTO `event_participation_eligibilty` VALUES (1,'public'),(2,'private');
/*!40000 ALTER TABLE `event_participation_eligibilty` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_payment_status`
--

DROP TABLE IF EXISTS `event_payment_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_payment_status` (
  `event_payment_status_id` int NOT NULL AUTO_INCREMENT,
  `event_payment_status_name` varchar(45) NOT NULL,
  PRIMARY KEY (`event_payment_status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_payment_status`
--

LOCK TABLES `event_payment_status` WRITE;
/*!40000 ALTER TABLE `event_payment_status` DISABLE KEYS */;
INSERT INTO `event_payment_status` VALUES (1,'free'),(2,'paid');
/*!40000 ALTER TABLE `event_payment_status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_registration`
--

DROP TABLE IF EXISTS `event_registration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_registration` (
  `user_email` varchar(100) NOT NULL,
  `event_event_id` int NOT NULL,
  `registered_date` date NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'registered' COMMENT 'registered or cancelled',
  `checked_in` tinyint NOT NULL DEFAULT '0',
  `reminder_sent` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`user_email`,`event_event_id`),
  KEY `fk_user_has_event_event1_idx` (`event_event_id`),
  KEY `fk_user_has_event_user1_idx` (`user_email`),
  CONSTRAINT `fk_user_has_event_event1` FOREIGN KEY (`event_event_id`) REFERENCES `event` (`event_id`),
  CONSTRAINT `fk_user_has_event_user1` FOREIGN KEY (`user_email`) REFERENCES `user` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_registration`
--

LOCK TABLES `event_registration` WRITE;
/*!40000 ALTER TABLE `event_registration` DISABLE KEYS */;
INSERT INTO `event_registration` VALUES ('anjali.silva@uep.test',7,'2026-10-08','registered',1,0),('anjali.silva@uep.test',10,'2026-12-06','registered',0,0),('dilini.jayasuriya@uep.test',12,'2026-05-10','registered',1,0),('dilini.jayasuriya@uep.test',13,'2026-12-06','registered',0,0),('external@uep.test',1,'2026-12-04','registered',0,0),('external@uep.test',6,'2026-11-15','registered',1,0),('external@uep.test',10,'2026-12-05','registered',0,0),('hiruni.senanayake@uep.test',12,'2026-05-15','registered',1,0),('ishara.madushan@uep.test',9,'2026-12-07','registered',0,0),('ishara.madushan@uep.test',11,'2026-09-10','registered',1,0),('nethmi.wickramasinghe@uep.test',6,'2026-11-12','registered',1,0),('ravindu.herath@uep.test',7,'2026-10-05','registered',1,0),('sachini.fernando@uep.test',1,'2026-12-02','registered',0,0),('sachini.fernando@uep.test',3,'2026-12-04','registered',0,0),('sachini.fernando@uep.test',8,'2026-10-20','registered',1,0),('staff@uep.test',3,'2026-12-01','registered',0,0),('staff@uep.test',7,'2026-09-30','registered',1,0),('student@uep.test',1,'2026-12-01','registered',0,0),('student@uep.test',2,'2026-12-02','registered',0,0),('student@uep.test',4,'2026-12-03','registered',0,0),('student@uep.test',5,'2026-12-08','registered',0,0),('student@uep.test',6,'2026-11-10','registered',1,0),('student@uep.test',7,'2026-10-01','registered',1,0),('student@uep.test',9,'2026-12-08','registered',0,0),('student@uep.test',11,'2026-09-05','registered',1,0),('student@uep.test',13,'2026-12-08','registered',0,0),('tharindu.bandara@uep.test',2,'2026-12-03','registered',0,0),('tharindu.bandara@uep.test',5,'2026-12-05','registered',0,0),('tharindu.bandara@uep.test',14,'2026-08-01','registered',1,0);
/*!40000 ALTER TABLE `event_registration` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_ticket`
--

DROP TABLE IF EXISTS `event_ticket`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_ticket` (
  `event_ticket_id` int NOT NULL AUTO_INCREMENT,
  `ticket_code` varchar(20) NOT NULL,
  `ticket_user_id` varchar(100) NOT NULL,
  `ticket_event_id` int NOT NULL,
  `ticket_issued_date_time` datetime NOT NULL,
  `ticket_validity` tinyint NOT NULL,
  PRIMARY KEY (`event_ticket_id`),
  UNIQUE KEY `ticket_code_UNIQUE` (`ticket_code`),
  KEY `fk_event_ticket_event_registration1_idx` (`ticket_user_id`,`ticket_event_id`),
  CONSTRAINT `fk_event_ticket_event_registration1` FOREIGN KEY (`ticket_user_id`, `ticket_event_id`) REFERENCES `event_registration` (`user_email`, `event_event_id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_ticket`
--

LOCK TABLES `event_ticket` WRITE;
/*!40000 ALTER TABLE `event_ticket` DISABLE KEYS */;
INSERT INTO `event_ticket` VALUES (1,'UEP-2026-00001','student@uep.test',1,'2026-12-01 10:15:00',1),(2,'UEP-2026-00002','student@uep.test',2,'2026-12-02 11:20:00',1),(3,'UEP-2026-00003','student@uep.test',4,'2026-12-03 09:05:00',1),(4,'UEP-2026-00004','student@uep.test',6,'2026-11-10 16:40:00',0),(5,'UEP-2026-00005','student@uep.test',7,'2026-10-01 08:30:00',0),(6,'UEP-2026-00006','student@uep.test',11,'2026-09-05 14:10:00',0),(7,'UEP-2026-00007','sachini.fernando@uep.test',1,'2026-12-02 12:00:00',1),(8,'UEP-2026-00008','sachini.fernando@uep.test',3,'2026-12-04 13:45:00',1),(9,'UEP-2026-00009','tharindu.bandara@uep.test',2,'2026-12-03 15:30:00',1),(10,'UEP-2026-00010','tharindu.bandara@uep.test',5,'2026-12-05 10:10:00',1),(11,'UEP-2026-00011','ishara.madushan@uep.test',9,'2026-12-07 19:25:00',1),(12,'UEP-2026-00012','nethmi.wickramasinghe@uep.test',6,'2026-11-12 10:00:00',0),(13,'UEP-2026-00013','external@uep.test',1,'2026-12-04 09:00:00',1),(14,'UEP-2026-00014','external@uep.test',10,'2026-12-05 20:15:00',1),(15,'UEP-2026-00015','external@uep.test',6,'2026-11-15 11:11:00',0),(16,'UEP-2026-00016','anjali.silva@uep.test',10,'2026-12-06 18:00:00',1),(17,'UEP-2026-00017','staff@uep.test',3,'2026-12-01 08:45:00',1),(18,'UEP-2026-T07b7e9','anjali.silva@uep.test',7,'2026-10-08 09:00:00',1),(19,'UEP-2026-T12548b','dilini.jayasuriya@uep.test',12,'2026-05-10 09:00:00',1),(20,'UEP-2026-T13548b','dilini.jayasuriya@uep.test',13,'2026-12-06 09:00:00',1),(21,'UEP-2026-T12fb3d','hiruni.senanayake@uep.test',12,'2026-05-15 09:00:00',1),(22,'UEP-2026-T119344','ishara.madushan@uep.test',11,'2026-09-10 09:00:00',1),(23,'UEP-2026-T071997','ravindu.herath@uep.test',7,'2026-10-05 09:00:00',1),(24,'UEP-2026-T08fe63','sachini.fernando@uep.test',8,'2026-10-20 09:00:00',1),(25,'UEP-2026-T0771c0','staff@uep.test',7,'2026-09-30 09:00:00',1),(26,'UEP-2026-T144a16','tharindu.bandara@uep.test',14,'2026-08-01 09:00:00',1),(33,'UEP-2026-00033','student@uep.test',5,'2026-12-08 16:11:04',1),(34,'UEP-2026-00034','student@uep.test',9,'2026-12-08 16:11:06',0),(35,'UEP-2026-00035','student@uep.test',13,'2026-12-08 16:11:29',1),(36,'UEP-2026-00036','student@uep.test',9,'2026-12-08 16:11:51',1);
/*!40000 ALTER TABLE `event_ticket` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faculty`
--

DROP TABLE IF EXISTS `faculty`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faculty` (
  `faculty_id` int NOT NULL AUTO_INCREMENT,
  `faculty_name` varchar(45) NOT NULL,
  `short_name` varchar(45) NOT NULL,
  PRIMARY KEY (`faculty_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faculty`
--

LOCK TABLES `faculty` WRITE;
/*!40000 ALTER TABLE `faculty` DISABLE KEYS */;
INSERT INTO `faculty` VALUES (1,'faculty of technology','tec'),(2,'faculty of applied science','aps'),(3,'faculty of social science & humanities','fssh'),(4,'faculty of managment','fms'),(5,'faculty of medicine & alied sciences','fmas'),(6,'faculty of agriculture','foa');
/*!40000 ALTER TABLE `faculty` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gender`
--

DROP TABLE IF EXISTS `gender`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gender` (
  `gender_id` int NOT NULL AUTO_INCREMENT,
  `gender_name` varchar(45) NOT NULL,
  PRIMARY KEY (`gender_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gender`
--

LOCK TABLES `gender` WRITE;
/*!40000 ALTER TABLE `gender` DISABLE KEYS */;
INSERT INTO `gender` VALUES (1,'male'),(2,'female');
/*!40000 ALTER TABLE `gender` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_album`
--

DROP TABLE IF EXISTS `media_album`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media_album` (
  `media_album_id` int NOT NULL AUTO_INCREMENT,
  `media_albumcol` varchar(45) DEFAULT NULL,
  `media_gallery` int NOT NULL,
  `image_path` varchar(250) DEFAULT NULL,
  `video_path` varchar(250) DEFAULT NULL,
  `uploaded_by` varchar(100) DEFAULT NULL COMMENT 'Email of the user or admin who uploaded it',
  `approval_status` int NOT NULL DEFAULT '2' COMMENT 'Admin uploads are approved (2), student uploads start pending (1)',
  `uploaded_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`media_album_id`),
  KEY `fk_media_album_media_gallery1_idx` (`media_gallery`),
  KEY `fk_media_album_approval_status1_idx` (`approval_status`),
  CONSTRAINT `fk_media_album_approval_status1` FOREIGN KEY (`approval_status`) REFERENCES `approval_status` (`approval_status_id`),
  CONSTRAINT `fk_media_album_media_gallery1` FOREIGN KEY (`media_gallery`) REFERENCES `media_gallery` (`media_gallery_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_album`
--

LOCK TABLES `media_album` WRITE;
/*!40000 ALTER TABLE `media_album` DISABLE KEYS */;
INSERT INTO `media_album` VALUES (1,'Book fair opening',1,'assets/Uploads/EventCard/library-book-fair.jpg',NULL,'admin@uep.test',2,'2026-12-08 15:50:22'),(2,'Research week posters',2,'assets/Uploads/EventCard/research-week.jpg',NULL,'admin@uep.test',2,'2026-12-08 15:50:22'),(3,'Keynote session',2,'assets/Uploads/EventCard/ai-research-symposium.jpg',NULL,'admin@uep.test',2,'2026-12-08 15:50:22'),(4,'Winning posters',3,'assets/Uploads/EventCard/poster-design.jpg',NULL,'admin@uep.test',2,'2026-12-08 15:50:22'),(5,'Bootcamp lab session',4,'assets/Uploads/EventCard/data-science-bootcamp.jpg',NULL,'admin@uep.test',2,'2026-12-08 15:50:22'),(6,'Lantern display',5,'assets/Uploads/EventCard/vesak-lanterns.jpg',NULL,'admin@uep.test',2,'2026-12-08 15:50:22'),(7,'Opening parade',6,'assets/Uploads/EventCard/sports-meet.jpg',NULL,'admin@uep.test',2,'2026-12-08 15:50:22'),(8,'100m final (video)',6,NULL,'assets/Uploads/Videos/100m_final.mp4','admin@uep.test',2,'2026-12-08 15:50:22'),(9,NULL,4,'assets/Uploads/Gallery/event11-5dfe7ed38a18f72f.jpg',NULL,'student@uep.test',1,'2026-12-08 16:19:11');
/*!40000 ALTER TABLE `media_album` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_gallery`
--

DROP TABLE IF EXISTS `media_gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media_gallery` (
  `media_gallery_id` int NOT NULL AUTO_INCREMENT,
  `event` int NOT NULL,
  PRIMARY KEY (`media_gallery_id`),
  KEY `fk_media_gallery_event1_idx` (`event`),
  CONSTRAINT `fk_media_gallery_event1` FOREIGN KEY (`event`) REFERENCES `event` (`event_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_gallery`
--

LOCK TABLES `media_gallery` WRITE;
/*!40000 ALTER TABLE `media_gallery` DISABLE KEYS */;
INSERT INTO `media_gallery` VALUES (1,6),(2,7),(3,8),(4,11),(5,12),(6,14);
/*!40000 ALTER TABLE `media_gallery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification`
--

DROP TABLE IF EXISTS `notification`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `user_email` varchar(100) NOT NULL,
  `title` varchar(120) NOT NULL,
  `body` varchar(250) NOT NULL,
  `icon` varchar(20) NOT NULL DEFAULT 'bell' COMMENT 'Icon name from include/helpers.php',
  `type` varchar(20) NOT NULL DEFAULT 'general' COMMENT 'general or reminder',
  `link` varchar(200) DEFAULT NULL,
  `is_read` tinyint NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  KEY `notification_user_idx` (`user_email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification`
--

LOCK TABLES `notification` WRITE;
/*!40000 ALTER TABLE `notification` DISABLE KEYS */;
INSERT INTO `notification` VALUES (1,'student@uep.test','Reminder: TechNova 2026 is soon','TechNova 2026 Innovation Expo starts on 20 Dec at 9:00 AM. Bring your ticket.','bell','reminder','eventReview.php?eventId=1',1,'2026-12-08 15:13:34'),(2,'student@uep.test','Ticket ready','Your ticket for RUSL Robotics Challenge Final is ready.','ticket','general','studentDashboard.php?page=tickets',1,'2026-12-08 13:13:34'),(3,'student@uep.test','Feedback approved','Your review of Annual Library Book Fair is now public.','check-circle','general','studentDashboard.php?page=feedback',1,'2026-12-07 16:13:34'),(4,'student@uep.test','New event in your faculty','Food Technology Expo registration is open.','calendar','general','eventReview.php?eventId=13',1,'2026-12-06 16:13:34'),(5,'student@uep.test','Give feedback on Rajarata Research Week','Tell the organisers what you thought.','message','general','studentDashboard.php?page=events&tab=past',1,'2026-12-03 16:13:34'),(6,'staff@uep.test','New invitation','You are invited as Judge at Food Technology Expo.','mail-open','general','staffDashboard.php?page=invitations',0,'2026-12-07 16:20:38'),(7,'staff@uep.test','New invitation','You are invited as Guest speaker at AI Research Symposium.','mail-open','general','staffDashboard.php?page=invitations',1,'2026-12-06 16:20:38');
/*!40000 ALTER TABLE `notification` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `receipt_no` varchar(20) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `event_id` int NOT NULL,
  `ticket_price` decimal(10,2) NOT NULL,
  `service_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL,
  `method` varchar(20) NOT NULL COMMENT 'card, wallet or bank',
  `status` varchar(20) NOT NULL COMMENT 'paid or refunded',
  `paid_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `receipt_no_UNIQUE` (`receipt_no`),
  KEY `fk_payment_user_idx` (`user_email`),
  KEY `fk_payment_event_idx` (`event_id`),
  CONSTRAINT `fk_payment_event` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`),
  CONSTRAINT `fk_payment_user` FOREIGN KEY (`user_email`) REFERENCES `user` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment`
--

LOCK TABLES `payment` WRITE;
/*!40000 ALTER TABLE `payment` DISABLE KEYS */;
INSERT INTO `payment` VALUES (1,'UEP-R-00001','external@uep.test',6,200.00,20.00,220.00,'card','paid','2026-11-15 11:11:00'),(2,'UEP-R-00002','nethmi.wickramasinghe@uep.test',6,200.00,20.00,220.00,'card','paid','2026-11-12 10:00:00'),(3,'UEP-R-00003','student@uep.test',6,200.00,20.00,220.00,'card','paid','2026-11-10 16:40:00'),(4,'UEP-R-00004','ishara.madushan@uep.test',9,500.00,20.00,520.00,'card','paid','2026-12-07 19:25:00'),(5,'UEP-R-00005','anjali.silva@uep.test',10,300.00,20.00,320.00,'card','paid','2026-12-06 18:00:00'),(6,'UEP-R-00006','external@uep.test',10,300.00,20.00,320.00,'card','paid','2026-12-05 20:15:00'),(7,'UEP-R-00007','student@uep.test',11,1500.00,20.00,1520.00,'card','paid','2026-09-05 14:10:00'),(8,'UEP-R-00008','student@uep.test',9,500.00,20.00,520.00,'card','refunded','2026-12-08 16:11:06'),(9,'UEP-R-00009','student@uep.test',9,500.00,20.00,520.00,'card','paid','2026-12-08 16:11:52');
/*!40000 ALTER TABLE `payment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `setting_id` int NOT NULL AUTO_INCREMENT,
  `setting_name` varchar(45) NOT NULL,
  `setting_value` varchar(45) NOT NULL,
  PRIMARY KEY (`setting_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'system_start','2025-08-01 00:00:00');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sponsorship`
--

DROP TABLE IF EXISTS `sponsorship`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sponsorship` (
  `user_email` varchar(100) NOT NULL,
  `event_event_id` int NOT NULL,
  `sponsorship_id` int NOT NULL AUTO_INCREMENT,
  `sponsorship_request` int NOT NULL,
  PRIMARY KEY (`sponsorship_id`),
  KEY `fk_user_has_event_event2_idx` (`event_event_id`),
  KEY `fk_user_has_event_user2_idx` (`user_email`),
  KEY `fk_Sponsorship_sponsorship_request1_idx` (`sponsorship_request`),
  CONSTRAINT `fk_Sponsorship_sponsorship_request1` FOREIGN KEY (`sponsorship_request`) REFERENCES `sponsorship_request` (`sponsorship_request_id`),
  CONSTRAINT `fk_user_has_event_event2` FOREIGN KEY (`event_event_id`) REFERENCES `event` (`event_id`),
  CONSTRAINT `fk_user_has_event_user2` FOREIGN KEY (`user_email`) REFERENCES `user` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sponsorship`
--

LOCK TABLES `sponsorship` WRITE;
/*!40000 ALTER TABLE `sponsorship` DISABLE KEYS */;
INSERT INTO `sponsorship` VALUES ('sponsor@uep.test',1,1,1),('sponsor@uep.test',2,2,2),('sponsor2@uep.test',5,3,3),('sponsor2@uep.test',9,4,4),('sponsor@uep.test',10,5,5),('sponsor2@uep.test',11,6,6),('sponsor@uep.test',9,7,7);
/*!40000 ALTER TABLE `sponsorship` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sponsorship_request`
--

DROP TABLE IF EXISTS `sponsorship_request`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sponsorship_request` (
  `sponsorship_request_id` int NOT NULL AUTO_INCREMENT,
  `sponsorship_request_desc` varchar(1000) NOT NULL COMMENT 'What the sponsor offers',
  `sponsorship_request_date_time` datetime NOT NULL,
  `approval_status` int NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Amount offered (LKR)',
  `sponsorship_type` varchar(40) NOT NULL DEFAULT 'Cash sponsorship',
  `return_request` varchar(1000) DEFAULT NULL COMMENT 'What the sponsor asks in return',
  `attachment_path` varchar(255) DEFAULT NULL,
  `admin_note` varchar(500) DEFAULT NULL COMMENT 'Reason the admin gives when approving or rejecting',
  `decided_at` datetime DEFAULT NULL,
  PRIMARY KEY (`sponsorship_request_id`),
  KEY `fk_sponsorship_request_approval_status1_idx` (`approval_status`),
  CONSTRAINT `fk_sponsorship_request_approval_status1` FOREIGN KEY (`approval_status`) REFERENCES `approval_status` (`approval_status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sponsorship_request`
--

LOCK TABLES `sponsorship_request` WRITE;
/*!40000 ALTER TABLE `sponsorship_request` DISABLE KEYS */;
INSERT INTO `sponsorship_request` VALUES (1,'Gold sponsorship for TechNova 2026: LKR 250,000 plus branded banners and a product stall.','2026-11-20 10:30:00',2,250000.00,'Cash sponsorship','Logo on posters and tickets, and a 5 minute talk at the opening.',NULL,NULL,'2026-11-21 08:10:00'),(2,'Prize sponsorship for the Robotics Challenge Final: LKR 100,000 for the top three teams.','2026-11-25 14:15:00',2,100000.00,'Prize sponsorship','Our name on the winners\' certificates.',NULL,NULL,'2026-11-26 10:00:00'),(3,'Refreshments for the Inter-Faculty Cricket Encounter.','2026-12-03 09:00:00',1,30000.00,'In-kind (goods)','A small stall near the pavilion.',NULL,NULL,NULL),(4,'Gaming peripherals and prize vouchers for the Esports Valorant Cup.','2026-12-05 16:45:00',1,50000.00,'In-kind (goods)','Brand banners on the stream overlay.',NULL,NULL,NULL),(5,'Sponsorship for Kadapatha Film Night in exchange for alcohol brand promotion.','2026-12-01 11:00:00',3,80000.00,'Cash sponsorship',NULL,NULL,'Alcohol promotion is not allowed at university events.','2026-12-02 09:30:00'),(6,'Silver sponsorship for the Data Science Bootcamp: LKR 75,000.','2026-08-28 13:20:00',2,75000.00,'Cash sponsorship','Logo on the bootcamp slides.',NULL,NULL,'2026-08-30 11:00:00'),(7,'Prize vouchers and two gaming laptops for the top teams of the Esports Valorant Cup.','2026-12-05 16:26:33',1,60000.00,'Prize sponsorship','Our logo on the tournament stream and a booth at the venue.',NULL,NULL,NULL);
/*!40000 ALTER TABLE `sponsorship_request` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_invitation`
--

DROP TABLE IF EXISTS `staff_invitation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff_invitation` (
  `invitation_id` int NOT NULL AUTO_INCREMENT,
  `event_id` int NOT NULL,
  `staff_email` varchar(100) NOT NULL,
  `invited_by` varchar(100) NOT NULL COMMENT 'Email of the admin who sent it',
  `role` varchar(40) NOT NULL COMMENT 'For example Guest speaker, Judge, Chief guest',
  `message` varchar(500) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'invited' COMMENT 'invited, accepted or declined',
  `staff_note` varchar(500) DEFAULT NULL COMMENT 'Note from the staff member to the organiser',
  `invited_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `responded_at` datetime DEFAULT NULL,
  PRIMARY KEY (`invitation_id`),
  UNIQUE KEY `one_invitation_per_event` (`event_id`,`staff_email`),
  KEY `fk_invitation_staff_idx` (`staff_email`),
  KEY `fk_invitation_admin_idx` (`invited_by`),
  CONSTRAINT `fk_invitation_admin` FOREIGN KEY (`invited_by`) REFERENCES `admin` (`email`),
  CONSTRAINT `fk_invitation_event` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`),
  CONSTRAINT `fk_invitation_staff` FOREIGN KEY (`staff_email`) REFERENCES `user` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_invitation`
--

LOCK TABLES `staff_invitation` WRITE;
/*!40000 ALTER TABLE `staff_invitation` DISABLE KEYS */;
INSERT INTO `staff_invitation` VALUES (1,3,'staff@uep.test','admin@uep.test','Guest speaker','We would be honoured if you could give a 20-minute talk on applied machine learning research at the faculty.','invited',NULL,'2026-12-06 16:20:38',NULL),(2,13,'staff@uep.test','admin@uep.test','Judge','Please help us judge the student product stalls in the afternoon session.','invited',NULL,'2026-12-07 16:20:38',NULL),(3,1,'staff@uep.test','admin@uep.test','Chief guest','Please open the expo and award the best innovation prize.','accepted','Happy to join. I will need a projector for the opening speech.','2026-11-28 16:20:38','2026-11-29 16:20:38'),(4,2,'staff@uep.test','admin@uep.test','Judge','Judge the robotics final round.','accepted',NULL,'2026-11-26 16:20:38','2026-11-27 16:20:38'),(5,5,'staff@uep.test','admin2@uep.test','Attendee','Join the staff team for the friendly match.','declined','Sorry, I am away that weekend.','2026-11-30 16:20:38','2026-12-01 16:20:38'),(6,7,'staff@uep.test','admin@uep.test','Session chair','Chair the morning research session.','accepted',NULL,'2026-09-20 10:00:00','2026-09-21 09:00:00'),(7,1,'chathura.ekanayake@uep.test','admin@uep.test','Judge','Judge the innovation stalls.','invited',NULL,'2026-12-07 16:20:38',NULL);
/*!40000 ALTER TABLE `staff_invitation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `email` varchar(100) NOT NULL,
  `f_name` varchar(45) NOT NULL,
  `l_name` varchar(45) NOT NULL,
  `organisation` varchar(100) DEFAULT NULL,
  `dob` date NOT NULL,
  `whatsapp_number` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender_id` int NOT NULL,
  `user_role_id` int NOT NULL,
  `faculty_id` int DEFAULT NULL,
  `status_id` int NOT NULL,
  `verification_code` int DEFAULT NULL,
  `otp_expires_at` datetime DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `registration_number` varchar(30) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `email_reminders` tinyint NOT NULL DEFAULT '1',
  `new_event_alerts` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`email`),
  KEY `fk_user_gender1_idx` (`gender_id`),
  KEY `fk_user_user_role1_idx` (`user_role_id`),
  KEY `fk_user_faculty1_idx` (`faculty_id`),
  KEY `fk_user_status1_idx` (`status_id`),
  KEY `fk_user_department1_idx` (`department_id`),
  CONSTRAINT `fk_user_department1` FOREIGN KEY (`department_id`) REFERENCES `department` (`department_id`),
  CONSTRAINT `fk_user_faculty1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`),
  CONSTRAINT `fk_user_gender1` FOREIGN KEY (`gender_id`) REFERENCES `gender` (`gender_id`),
  CONSTRAINT `fk_user_status1` FOREIGN KEY (`status_id`) REFERENCES `user_status` (`user_status_id`),
  CONSTRAINT `fk_user_user_role1` FOREIGN KEY (`user_role_id`) REFERENCES `user_role` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES ('anjali.silva@uep.test','Anjali','Silva',NULL,'2000-10-08','0772345602','$2y$10$b4rZ70qVxosq24iwYWkM8ui.9hIo5IEh9e0oTJ2Q7XCeVqz.ZcYYS',2,3,NULL,1,NULL,NULL,NULL,NULL,'2026-06-15 10:00:00',1,1),('chathura.ekanayake@uep.test','Mr. Chathura','Ekanayake',NULL,'1988-12-01','0702345603','$2y$10$fh4atfBOY/gAcg518UizouvcGMQeos/gWXvEPi7FLg7p9gQ..HUQ2',1,4,4,1,NULL,NULL,23,NULL,'2026-06-15 10:00:00',1,1),('deactivated.student@uep.test','Pasindu','Gamage',NULL,'2002-08-25','0712345609','$2y$10$CVf5FFyDltAaV1FjZw41ge.zo2mJgSJL20lgtNUvXSD4zE6NiQGcy',1,2,1,2,NULL,NULL,3,NULL,'2026-06-15 10:00:00',1,1),('dilini.jayasuriya@uep.test','Dilini','Jayasuriya',NULL,'2003-01-30','0712345604','$2y$10$/wqTnfzvCwlofx/qQYTJnefoPR1mBc0oD6UtXo4KZxIen4s3EUPlS',2,2,1,1,NULL,NULL,5,NULL,'2026-06-15 10:00:00',1,1),('external@uep.test','Malith','Gunawardena',NULL,'1999-02-17','0772345601','$2y$10$pf3wOriP7ygukSu7K4lrIufpFUB.urEys/FTSNaYwwg7NO3SJJTNa',1,3,NULL,1,NULL,NULL,NULL,NULL,'2026-06-15 10:00:00',1,1),('hiruni.senanayake@uep.test','Hiruni','Senanayake',NULL,'2003-04-03','0712345608','$2y$10$m.dgZi1Y/f/dvuenYvQ44eZ8fqq8LaojBxqJJCHHjIoZKBbvWrrUO',2,2,6,1,NULL,NULL,46,NULL,'2026-06-15 10:00:00',1,1),('ishara.madushan@uep.test','Ishara','Madushan',NULL,'2002-09-18','0712345605','$2y$10$ckgCnHsG/DEEPnKvmD4VW.9EzUNTvigrZbbt79BdJ0Qz2oO0nrukq',1,2,2,1,NULL,NULL,9,NULL,'2026-06-15 10:00:00',1,1),('nadeesha.rajapaksha@uep.test','Ms. Nadeesha','Rajapaksha',NULL,'1990-03-11','0702345602','$2y$10$d4ylsENxo1ipgPr/3fttceW2w6EcBpD/v3ZIgf.w/jRx23M.zAXT6',2,4,1,1,NULL,NULL,2,NULL,'2026-06-15 10:00:00',1,1),('nethmi.wickramasinghe@uep.test','Nethmi','Wickramasinghe',NULL,'2002-05-09','0712345606','$2y$10$qlwSBY/t9lpr1dxqs..t7OgQu8v9SbWdvIA1Dqj3T7shDhC7RlPP6',2,2,4,1,NULL,NULL,24,NULL,'2026-06-15 10:00:00',1,1),('newsponsor@uep.test','Ruwini','Fernando','Island Print House','1990-04-12','0771234599','$2y$10$Qj1PW0exLFIHynxXh8gjhe8wTL8jlvSxl/vYrVATBt9JmugnlZHVe',2,5,NULL,3,NULL,NULL,NULL,NULL,'2026-12-07 16:46:05',1,1),('ravindu.herath@uep.test','Ravindu','Herath',NULL,'2001-12-12','0712345607','$2y$10$Yj/9YqZOWdL5bT4fPp1BSOewEajVDxxKkpeC460MfuPcE3GNDbP4m',1,2,3,1,NULL,NULL,11,NULL,'2026-06-15 10:00:00',1,1),('sachini.fernando@uep.test','Sachini','Fernando',NULL,'2002-07-22','0712345602','$2y$10$uwNZx1NORNyGtmQ.jKobPubvZwr2wfF6BGtzt6nJyO9DHP/uN2lO2',2,2,1,1,NULL,NULL,1,NULL,'2026-06-15 10:00:00',1,1),('sponsor2@uep.test','Shalika','Mendis','Ceylon Fresh Foods','1983-01-27','0112345602','$2y$10$DgbxoX6fCfm3qYwWxcY/TOeKBWafqtuSeQRou4fjkgPqD9YGjZPXm',2,5,NULL,1,NULL,NULL,NULL,NULL,'2026-06-15 10:00:00',1,1),('sponsor@uep.test','Asela','Jayawardena','Lanka Tech Solutions','1980-09-14','0112345601','$2y$10$Qj1PW0exLFIHynxXh8gjhe8wTL8jlvSxl/vYrVATBt9JmugnlZHVe',1,5,NULL,1,NULL,NULL,NULL,NULL,'2026-06-15 10:00:00',1,1),('staff@uep.test','Dr. Ruwan','Kumara',NULL,'1985-06-21','0702345601','$2y$10$QSl6UOubo0aHJ0VEqcXDK.PaA5JdYFyqrmIG8BysW.millQCTLww6',1,4,1,1,NULL,NULL,1,NULL,'2026-06-15 10:00:00',1,1),('student@uep.test','Kavindu','Perera',NULL,'2002-03-14','0712345601','$2y$10$lGtjbiwcAtJyRsu8vaIfSeeVZyrsBXBen1qHvqu6WbtOyQ.He49uW',1,2,1,1,NULL,NULL,1,'ITT/2023/001','2026-06-15 10:00:00',1,1),('tharindu.bandara@uep.test','Tharindu','Bandara',NULL,'2001-11-05','0712345603','$2y$10$T7kbCL/WficD5oS6r/.BnOpCmZwDyH42pA7QmtiZgp.GSVOLIaUZS',1,2,1,1,NULL,NULL,2,NULL,'2026-06-15 10:00:00',1,1);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role`
--

DROP TABLE IF EXISTS `user_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_role` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(45) NOT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role`
--

LOCK TABLES `user_role` WRITE;
/*!40000 ALTER TABLE `user_role` DISABLE KEYS */;
INSERT INTO `user_role` VALUES (1,'guest'),(2,'internal student'),(3,'external user'),(4,'staff member'),(5,'sponsor'),(6,'admin'),(7,'super admin');
/*!40000 ALTER TABLE `user_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_status`
--

DROP TABLE IF EXISTS `user_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_status` (
  `user_status_id` int NOT NULL AUTO_INCREMENT,
  `user_status_name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`user_status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_status`
--

LOCK TABLES `user_status` WRITE;
/*!40000 ALTER TABLE `user_status` DISABLE KEYS */;
INSERT INTO `user_status` VALUES (1,'active'),(2,'deactive'),(3,'pending');
/*!40000 ALTER TABLE `user_status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'uep_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
