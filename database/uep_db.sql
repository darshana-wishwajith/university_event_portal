-- --------------------------------------------------------
-- Host:                         uep-db-darshanawishwajith494-6a66.c.aivencloud.com
-- Server version:               8.0.35 - Source distribution
-- Server OS:                    Linux
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for uep_db
CREATE DATABASE IF NOT EXISTS `uep_db` /*!40100 DEFAULT CHARACTER SET utf8mb3 */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `uep_db`;

-- Dumping structure for table uep_db.admin
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_email` varchar(100) NOT NULL,
  `password` varchar(45) NOT NULL,
  PRIMARY KEY (`admin_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.admin: ~0 rows (approximately)

-- Dumping structure for table uep_db.department
CREATE TABLE IF NOT EXISTS `department` (
  `department_id` int NOT NULL,
  `department_name` varchar(45) NOT NULL,
  `faculty` int NOT NULL,
  PRIMARY KEY (`department_id`),
  KEY `fk_department_faculty_idx` (`faculty`),
  CONSTRAINT `fk_department_faculty` FOREIGN KEY (`faculty`) REFERENCES `faculty` (`faculty_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.department: ~0 rows (approximately)
INSERT IGNORE INTO `department` (`department_id`, `department_name`, `faculty`) VALUES
	(1, 'infomation & communication technology', 1);

-- Dumping structure for table uep_db.event
CREATE TABLE IF NOT EXISTS `event` (
  `event_id` int NOT NULL,
  `event_name` varchar(45) NOT NULL,
  `event_description` varchar(500) NOT NULL,
  `event_time` varchar(45) NOT NULL,
  `event_venue` varchar(45) NOT NULL,
  `event_payment_status` int NOT NULL,
  `event_participation_eligibilty` int NOT NULL,
  `event_happening_status` int NOT NULL,
  PRIMARY KEY (`event_id`),
  KEY `fk_event_event_type1_idx` (`event_payment_status`),
  KEY `fk_event_event_participation_eligibilty1_idx` (`event_participation_eligibilty`),
  KEY `fk_event_event_happening_status1_idx` (`event_happening_status`),
  CONSTRAINT `fk_event_event_happening_status1` FOREIGN KEY (`event_happening_status`) REFERENCES `event_happening_status` (`event_happening_status_id`),
  CONSTRAINT `fk_event_event_participation_eligibilty1` FOREIGN KEY (`event_participation_eligibilty`) REFERENCES `event_participation_eligibilty` (`event_participation_eligibilty_id`),
  CONSTRAINT `fk_event_event_type1` FOREIGN KEY (`event_payment_status`) REFERENCES `event_payment_status` (`event_payment_status_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event: ~0 rows (approximately)

-- Dumping structure for table uep_db.event_happening_status
CREATE TABLE IF NOT EXISTS `event_happening_status` (
  `event_happening_status_id` int NOT NULL AUTO_INCREMENT,
  `event_happening_status_name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`event_happening_status_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_happening_status: ~0 rows (approximately)

-- Dumping structure for table uep_db.event_participation_eligibilty
CREATE TABLE IF NOT EXISTS `event_participation_eligibilty` (
  `event_participation_eligibilty_id` int NOT NULL AUTO_INCREMENT,
  `event_participation_eligibilty_name` varchar(45) NOT NULL,
  PRIMARY KEY (`event_participation_eligibilty_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_participation_eligibilty: ~0 rows (approximately)

-- Dumping structure for table uep_db.event_payment_status
CREATE TABLE IF NOT EXISTS `event_payment_status` (
  `event_payment_status_id` int NOT NULL AUTO_INCREMENT,
  `event_payment_status_name` varchar(45) NOT NULL,
  PRIMARY KEY (`event_payment_status_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_payment_status: ~0 rows (approximately)

-- Dumping structure for table uep_db.event_registration
CREATE TABLE IF NOT EXISTS `event_registration` (
  `user_email` varchar(100) NOT NULL,
  `event_event_id` int NOT NULL,
  `registered_date` date NOT NULL,
  PRIMARY KEY (`user_email`,`event_event_id`),
  KEY `fk_user_has_event_event1_idx` (`event_event_id`),
  KEY `fk_user_has_event_user1_idx` (`user_email`),
  CONSTRAINT `fk_user_has_event_event1` FOREIGN KEY (`event_event_id`) REFERENCES `event` (`event_id`),
  CONSTRAINT `fk_user_has_event_user1` FOREIGN KEY (`user_email`) REFERENCES `user` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_registration: ~0 rows (approximately)

-- Dumping structure for table uep_db.faculty
CREATE TABLE IF NOT EXISTS `faculty` (
  `faculty_id` int NOT NULL AUTO_INCREMENT,
  `faculty_name` varchar(45) NOT NULL,
  PRIMARY KEY (`faculty_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.faculty: ~0 rows (approximately)
INSERT IGNORE INTO `faculty` (`faculty_id`, `faculty_name`) VALUES
	(1, 'faculty of technology');

-- Dumping structure for table uep_db.gender
CREATE TABLE IF NOT EXISTS `gender` (
  `gender_id` int NOT NULL AUTO_INCREMENT,
  `gender_name` varchar(45) NOT NULL,
  PRIMARY KEY (`gender_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.gender: ~2 rows (approximately)
INSERT IGNORE INTO `gender` (`gender_id`, `gender_name`) VALUES
	(1, 'Male'),
	(2, 'Female');

-- Dumping structure for table uep_db.settings
CREATE TABLE IF NOT EXISTS `settings` (
  `setting_id` int NOT NULL AUTO_INCREMENT,
  `setting_name` varchar(45) NOT NULL,
  `setting_value` varchar(45) NOT NULL,
  PRIMARY KEY (`setting_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.settings: ~0 rows (approximately)

-- Dumping structure for table uep_db.user
CREATE TABLE IF NOT EXISTS `user` (
  `email` varchar(100) NOT NULL,
  `f_name` varchar(45) NOT NULL,
  `l_name` varchar(45) NOT NULL,
  `dob` date NOT NULL,
  `whatsapp_number` varchar(10) NOT NULL,
  `password` varchar(256) NOT NULL,
  `gender_id` int NOT NULL,
  `user_role_id` int NOT NULL,
  `faculty_id` int NOT NULL,
  `status_id` int NOT NULL,
  `verification_code` int DEFAULT NULL,
  PRIMARY KEY (`email`),
  KEY `fk_user_gender1_idx` (`gender_id`),
  KEY `fk_user_user_role1_idx` (`user_role_id`),
  KEY `fk_user_faculty1_idx` (`faculty_id`),
  KEY `fk_user_status1_idx` (`status_id`),
  CONSTRAINT `fk_user_faculty1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`),
  CONSTRAINT `fk_user_gender1` FOREIGN KEY (`gender_id`) REFERENCES `gender` (`gender_id`),
  CONSTRAINT `fk_user_status1` FOREIGN KEY (`status_id`) REFERENCES `user_status` (`user_status_id`),
  CONSTRAINT `fk_user_user_role1` FOREIGN KEY (`user_role_id`) REFERENCES `user_role` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.user: ~0 rows (approximately)
INSERT IGNORE INTO `user` (`email`, `f_name`, `l_name`, `dob`, `whatsapp_number`, `password`, `gender_id`, `user_role_id`, `faculty_id`, `status_id`, `verification_code`) VALUES
	('darshana@uep.tec.rjt.ac.lk', 'Darshana', 'Bandara', '2003-09-18', '0762389877', '1234', 1, 1, 1, 1, NULL);

-- Dumping structure for table uep_db.user_role
CREATE TABLE IF NOT EXISTS `user_role` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(45) NOT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.user_role: ~4 rows (approximately)
INSERT IGNORE INTO `user_role` (`role_id`, `role_name`) VALUES
	(1, 'student'),
	(2, 'admin'),
	(3, 'sponsor'),
	(4, 'other');

-- Dumping structure for table uep_db.user_status
CREATE TABLE IF NOT EXISTS `user_status` (
  `user_status_id` int NOT NULL AUTO_INCREMENT,
  `user_status_name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`user_status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.user_status: ~2 rows (approximately)
INSERT IGNORE INTO `user_status` (`user_status_id`, `user_status_name`) VALUES
	(1, 'active'),
	(2, 'deactive');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
