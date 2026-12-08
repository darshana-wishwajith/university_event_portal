-- --------------------------------------------------------
-- Host:                         uep-db-darshanawishwajith494-6a66.c.aivencloud.com
-- Server version:               8.0.35 - Source distribution
-- Server OS:                    Linux
-- HeidiSQL Version:             12.12.0.7122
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
  `email` varchar(100) NOT NULL,
  `name` varchar(45) NOT NULL,
  `password` varchar(45) NOT NULL,
  `verification_code` varchar(6) DEFAULT NULL,
  `user_role_id` int NOT NULL,
  PRIMARY KEY (`email`),
  KEY `fk_admin_user_role1_idx` (`user_role_id`),
  CONSTRAINT `fk_admin_user_role1` FOREIGN KEY (`user_role_id`) REFERENCES `user_role` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.admin: ~2 rows (approximately)
INSERT IGNORE INTO `admin` (`email`, `name`, `password`, `verification_code`, `user_role_id`) VALUES
	('admin1@uep.tec.rjt.ac.lk', 'Tech Admin', '1234', '759319', 6),
	('superadmin1@uep.tec.rjt.ac.lk', 'Tech Super Admin', '1234', '', 7);

-- Dumping structure for table uep_db.approval_status
CREATE TABLE IF NOT EXISTS `approval_status` (
  `approval_status_id` int NOT NULL AUTO_INCREMENT,
  `approval_status_name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`approval_status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.approval_status: ~2 rows (approximately)
INSERT IGNORE INTO `approval_status` (`approval_status_id`, `approval_status_name`) VALUES
	(1, 'pending'),
	(2, 'approved'),
	(3, 'rejected');

-- Dumping structure for table uep_db.chat_with_admin
CREATE TABLE IF NOT EXISTS `chat_with_admin` (
  `user_email` varchar(100) NOT NULL,
  `admin_admin_email` varchar(100) NOT NULL,
  `chat_id` int NOT NULL AUTO_INCREMENT,
  `sender` varchar(45) NOT NULL,
  `reciver` varchar(45) NOT NULL,
  `message` varchar(250) NOT NULL,
  `datetime` datetime NOT NULL,
  PRIMARY KEY (`chat_id`),
  KEY `fk_user_has_admin_admin1_idx` (`admin_admin_email`),
  KEY `fk_user_has_admin_user1_idx` (`user_email`),
  CONSTRAINT `fk_user_has_admin_admin1` FOREIGN KEY (`admin_admin_email`) REFERENCES `admin` (`email`),
  CONSTRAINT `fk_user_has_admin_user1` FOREIGN KEY (`user_email`) REFERENCES `user` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.chat_with_admin: ~0 rows (approximately)

-- Dumping structure for table uep_db.department
CREATE TABLE IF NOT EXISTS `department` (
  `department_id` int NOT NULL,
  `department_name` varchar(45) NOT NULL,
  `faculty` int NOT NULL,
  PRIMARY KEY (`department_id`),
  KEY `fk_department_faculty_idx` (`faculty`),
  CONSTRAINT `fk_department_faculty` FOREIGN KEY (`faculty`) REFERENCES `faculty` (`faculty_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.department: ~39 rows (approximately)
INSERT IGNORE INTO `department` (`department_id`, `department_name`, `faculty`) VALUES
	(1, 'infomation & communication technology', 1),
	(2, 'electrical & electronic technology', 1),
	(3, 'meterials technology', 1),
	(4, 'bio process technology', 1),
	(5, 'food technology', 1),
	(6, 'physical sciences', 2),
	(7, 'biological sciences', 2),
	(8, 'chemical sciences', 2),
	(9, 'computing', 2),
	(10, 'health promotion', 2),
	(11, 'archaeology and heritage management', 3),
	(12, 'english language teaching', 3),
	(13, 'Social Sciences', 3),
	(14, 'languages', 3),
	(15, 'humanities', 3),
	(16, 'environmental management', 3),
	(17, 'economics', 3),
	(18, 'information technology', 3),
	(19, 'accountancy and finance', 4),
	(20, 'human resource management', 4),
	(21, 'tourism and hospitality management', 4),
	(22, 'marketing management', 4),
	(23, 'business management', 4),
	(24, 'information systems', 4),
	(25, 'anatomy', 5),
	(26, 'biochemistry', 5),
	(27, 'community medicine', 5),
	(28, 'family medicine', 5),
	(29, 'forensic medicine', 5),
	(30, 'gynaecology and obstetrics', 5),
	(31, 'medical education', 5),
	(32, 'medicine', 5),
	(33, 'microbiology', 5),
	(34, 'pathology', 5),
	(35, 'Paediatrics', 5),
	(36, 'parasitology', 5),
	(37, 'pharmacology', 5),
	(38, 'physiology', 5),
	(39, 'psychiatry', 5),
	(40, 'radiology & anesthesiology', 5),
	(41, 'surgery', 5),
	(42, 'Agricultural Engineering', 6),
	(43, 'Soil Science', 6),
	(44, 'Agricultural Systems', 6),
	(45, 'Animal and Food Sciences', 6),
	(46, 'Plant Sciences', 6);

-- Dumping structure for table uep_db.event
CREATE TABLE IF NOT EXISTS `event` (
  `event_id` int NOT NULL,
  `event_name` varchar(45) NOT NULL,
  `event_description` varchar(500) NOT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` varchar(45) NOT NULL,
  `event_venue` varchar(45) NOT NULL,
  `event_payment_status` int NOT NULL,
  `event_participation_eligibilty` int NOT NULL,
  `event_happening_status` int NOT NULL,
  `category_id` int NOT NULL,
  `event_image_id` int NOT NULL,
  PRIMARY KEY (`event_id`),
  KEY `fk_event_event_type1_idx` (`event_payment_status`),
  KEY `fk_event_event_participation_eligibilty1_idx` (`event_participation_eligibilty`),
  KEY `fk_event_event_happening_status1_idx` (`event_happening_status`),
  KEY `fk_event_event_categories1_idx` (`category_id`),
  KEY `fk_event_event_image1_idx` (`event_image_id`),
  CONSTRAINT `fk_event_event_categories1` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`category_id`),
  CONSTRAINT `fk_event_event_happening_status1` FOREIGN KEY (`event_happening_status`) REFERENCES `event_happening_status` (`event_happening_status_id`),
  CONSTRAINT `fk_event_event_image1` FOREIGN KEY (`event_image_id`) REFERENCES `event_image` (`event_image_id`),
  CONSTRAINT `fk_event_event_participation_eligibilty1` FOREIGN KEY (`event_participation_eligibilty`) REFERENCES `event_participation_eligibilty` (`event_participation_eligibilty_id`),
  CONSTRAINT `fk_event_event_type1` FOREIGN KEY (`event_payment_status`) REFERENCES `event_payment_status` (`event_payment_status_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event: ~7 rows (approximately)
INSERT IGNORE INTO `event` (`event_id`, `event_name`, `event_description`, `event_date`, `event_time`, `event_venue`, `event_payment_status`, `event_participation_eligibilty`, `event_happening_status`, `category_id`, `event_image_id`) VALUES
	(1, 'Kadapatha', 'A film Reviewing Event', '2025-11-12', '22:30', 'Faculty of Technology', 1, 1, 1, 2, 1),
	(2, 'Career Workshop', 'Skill development Seminar', '2025-07-12', '14:00', 'Faculty of Social Science', 1, 2, 1, 1, 2),
	(3, 'Innovation Expo', 'Show case for student projects', '2025-10-12', '09:00', 'Faculty of Technology', 1, 1, 3, 2, 6),
	(4, 'Library book sale', 'Annual clearence of old books', '2025-11-18', '10:00', 'Faculty of Management', 2, 1, 1, 1, 4),
	(5, 'Inter Faculty cricket match', 'Sport competition', '2025-12-05', '10:00', 'Faculty of Technology', 1, 2, 1, 3, 5),
	(6, 'Robotics Challenge Final', 'Final round of robotic competition ', '2025-10-03', '09:00', 'Facuty of Technology', 1, 1, 1, 2, 7),
	(7, 'Faculty Research Symposium', 'Presentations on recent academic research', '2025-11-12', '12:00', 'Faculty of Applied sciences', 1, 2, 2, 1, 8);

-- Dumping structure for table uep_db.event_categories
CREATE TABLE IF NOT EXISTS `event_categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(45) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_categories: ~4 rows (approximately)
INSERT IGNORE INTO `event_categories` (`category_id`, `category_name`) VALUES
	(1, 'Educational'),
	(2, 'Entertainment'),
	(3, 'Sport'),
	(4, 'E-Sport'),
	(5, 'Aesthetic');

-- Dumping structure for table uep_db.event_feedback
CREATE TABLE IF NOT EXISTS `event_feedback` (
  `event_feedback_id` int NOT NULL AUTO_INCREMENT,
  `Added_datetime` datetime NOT NULL,
  `feedback_content` varchar(250) NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_feedback: ~0 rows (approximately)

-- Dumping structure for table uep_db.event_happening_status
CREATE TABLE IF NOT EXISTS `event_happening_status` (
  `event_happening_status_id` int NOT NULL AUTO_INCREMENT,
  `event_happening_status_name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`event_happening_status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_happening_status: ~2 rows (approximately)
INSERT IGNORE INTO `event_happening_status` (`event_happening_status_id`, `event_happening_status_name`) VALUES
	(1, 'upcoming'),
	(2, 'ongoing'),
	(3, 'past');

-- Dumping structure for table uep_db.event_image
CREATE TABLE IF NOT EXISTS `event_image` (
  `event_image_id` int NOT NULL AUTO_INCREMENT,
  `event_image_path` varchar(200) NOT NULL,
  PRIMARY KEY (`event_image_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_image: ~7 rows (approximately)
INSERT IGNORE INTO `event_image` (`event_image_id`, `event_image_path`) VALUES
	(1, 'assets\\Uploads\\EventCard\\event_img_placeholder.png'),
	(2, 'assets\\Uploads\\EventCard\\AI reaserch.jpg"'),
	(3, 'assets\\Uploads\\EventCard\\skill develop.jpg"'),
	(4, 'assets\\Uploads\\EventCard\\book.jpg"'),
	(5, 'assets\\Uploads\\EventCard\\cricket.jpg"'),
	(6, 'assets\\Uploads\\EventCard\\ino 1.jpg"'),
	(7, 'assets\\Uploads\\EventCard\\robot.jpg"'),
	(8, 'assets\\Uploads\\EventCard\\res 1.jpg"');

-- Dumping structure for table uep_db.event_participation_eligibilty
CREATE TABLE IF NOT EXISTS `event_participation_eligibilty` (
  `event_participation_eligibilty_id` int NOT NULL AUTO_INCREMENT,
  `event_participation_eligibilty_name` varchar(45) NOT NULL,
  PRIMARY KEY (`event_participation_eligibilty_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_participation_eligibilty: ~2 rows (approximately)
INSERT IGNORE INTO `event_participation_eligibilty` (`event_participation_eligibilty_id`, `event_participation_eligibilty_name`) VALUES
	(1, 'public'),
	(2, 'private');

-- Dumping structure for table uep_db.event_payment_status
CREATE TABLE IF NOT EXISTS `event_payment_status` (
  `event_payment_status_id` int NOT NULL AUTO_INCREMENT,
  `event_payment_status_name` varchar(45) NOT NULL,
  PRIMARY KEY (`event_payment_status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_payment_status: ~2 rows (approximately)
INSERT IGNORE INTO `event_payment_status` (`event_payment_status_id`, `event_payment_status_name`) VALUES
	(1, 'free'),
	(2, 'paid');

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
INSERT IGNORE INTO `event_registration` (`user_email`, `event_event_id`, `registered_date`) VALUES
	('darshana@uep.tec.rjt.ac.lk', 1, '2025-11-12');

-- Dumping structure for table uep_db.event_ticket
CREATE TABLE IF NOT EXISTS `event_ticket` (
  `event_ticket_id` int NOT NULL AUTO_INCREMENT,
  `ticket_user_id` varchar(100) NOT NULL,
  `ticket_event_id` int NOT NULL,
  `ticket_issued_date_time` datetime NOT NULL,
  `ticket_validity` tinyint NOT NULL,
  PRIMARY KEY (`event_ticket_id`),
  KEY `fk_event_ticket_event_registration1_idx` (`ticket_user_id`,`ticket_event_id`),
  CONSTRAINT `fk_event_ticket_event_registration1` FOREIGN KEY (`ticket_user_id`, `ticket_event_id`) REFERENCES `event_registration` (`user_email`, `event_event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.event_ticket: ~0 rows (approximately)

-- Dumping structure for table uep_db.faculty
CREATE TABLE IF NOT EXISTS `faculty` (
  `faculty_id` int NOT NULL AUTO_INCREMENT,
  `faculty_name` varchar(45) NOT NULL,
  `short_name` varchar(45) NOT NULL,
  PRIMARY KEY (`faculty_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.faculty: ~6 rows (approximately)
INSERT IGNORE INTO `faculty` (`faculty_id`, `faculty_name`, `short_name`) VALUES
	(1, 'faculty of technology', 'tec'),
	(2, 'faculty of applied science', 'aps'),
	(3, 'faculty of social science & humanities', 'fssh'),
	(4, 'faculty of managment', 'fms'),
	(5, 'faculty of medicine & alied sciences', 'fmas'),
	(6, 'faculty of agriculture', 'foa');

-- Dumping structure for table uep_db.gender
CREATE TABLE IF NOT EXISTS `gender` (
  `gender_id` int NOT NULL AUTO_INCREMENT,
  `gender_name` varchar(45) NOT NULL,
  PRIMARY KEY (`gender_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.gender: ~2 rows (approximately)
INSERT IGNORE INTO `gender` (`gender_id`, `gender_name`) VALUES
	(1, 'male'),
	(2, 'female');

-- Dumping structure for table uep_db.media_album
CREATE TABLE IF NOT EXISTS `media_album` (
  `media_album_id` int NOT NULL AUTO_INCREMENT,
  `media_albumcol` varchar(45) DEFAULT NULL,
  `media_gallery` int NOT NULL,
  `image_path` varchar(250) DEFAULT NULL,
  `video_path` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`media_album_id`),
  KEY `fk_media_album_media_gallery1_idx` (`media_gallery`),
  CONSTRAINT `fk_media_album_media_gallery1` FOREIGN KEY (`media_gallery`) REFERENCES `media_gallery` (`media_gallery_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.media_album: ~0 rows (approximately)

-- Dumping structure for table uep_db.media_gallery
CREATE TABLE IF NOT EXISTS `media_gallery` (
  `media_gallery_id` int NOT NULL AUTO_INCREMENT,
  `event` int NOT NULL,
  PRIMARY KEY (`media_gallery_id`),
  KEY `fk_media_gallery_event1_idx` (`event`),
  CONSTRAINT `fk_media_gallery_event1` FOREIGN KEY (`event`) REFERENCES `event` (`event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.media_gallery: ~0 rows (approximately)

-- Dumping structure for table uep_db.settings
CREATE TABLE IF NOT EXISTS `settings` (
  `setting_id` int NOT NULL AUTO_INCREMENT,
  `setting_name` varchar(45) NOT NULL,
  `setting_value` varchar(45) NOT NULL,
  PRIMARY KEY (`setting_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.settings: ~0 rows (approximately)
INSERT IGNORE INTO `settings` (`setting_id`, `setting_name`, `setting_value`) VALUES
	(1, 'system_start', '2025-08-01 00:00:00');

-- Dumping structure for table uep_db.Sponsorship
CREATE TABLE IF NOT EXISTS `Sponsorship` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.Sponsorship: ~0 rows (approximately)

-- Dumping structure for table uep_db.sponsorship_request
CREATE TABLE IF NOT EXISTS `sponsorship_request` (
  `sponsorship_request_id` int NOT NULL,
  `sponsorship_request_desc` varchar(250) NOT NULL,
  `sponsorship_request_date_time` datetime NOT NULL,
  `approval_status` int NOT NULL,
  PRIMARY KEY (`sponsorship_request_id`),
  KEY `fk_sponsorship_request_approval_status1_idx` (`approval_status`),
  CONSTRAINT `fk_sponsorship_request_approval_status1` FOREIGN KEY (`approval_status`) REFERENCES `approval_status` (`approval_status_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.sponsorship_request: ~0 rows (approximately)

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
  `faculty_id` int DEFAULT NULL,
  `status_id` int NOT NULL,
  `verification_code` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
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

-- Dumping data for table uep_db.user: ~5 rows (approximately)
INSERT IGNORE INTO `user` (`email`, `f_name`, `l_name`, `dob`, `whatsapp_number`, `password`, `gender_id`, `user_role_id`, `faculty_id`, `status_id`, `verification_code`, `department_id`) VALUES
	('darshana@uep.tec.rjt.ac.lk', 'Darshana', 'Bandara', '2003-09-18', '0762389877', '1234', 1, 2, 1, 1, 635495, NULL),
	('darshanaw@gmail.com', 'Darshana', 'Wishwa', '2025-11-07', '0751010456', '12345678', 1, 2, 1, 1, NULL, 1),
	('darshanawishwajith494@gmail.com', 'Darshana', 'Wishwajith', '2001-06-08', '0771234567', 'darshana12345', 1, 2, 1, 1, 238025, 1),
	('lahiru@gmail.com', 'Lahiru', 'Sahan', '2000-06-15', '0751010456', '1234567890', 1, 3, NULL, 1, NULL, NULL),
	('sponsor1@gmail.com', 'john', 'doe', '2014-02-12', '0771234567', '12345678', 1, 5, NULL, 1, NULL, NULL),
	('student1@gmail.com', 'john', 'doe', '2025-11-12', '0771234567', '12345678', 1, 2, 1, 1, NULL, NULL);

-- Dumping structure for table uep_db.user_role
CREATE TABLE IF NOT EXISTS `user_role` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(45) NOT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table uep_db.user_role: ~6 rows (approximately)
INSERT IGNORE INTO `user_role` (`role_id`, `role_name`) VALUES
	(1, 'guest'),
	(2, 'internal student'),
	(3, 'external user'),
	(4, 'staff member'),
	(5, 'sponsor'),
	(6, 'admin'),
	(7, 'super admin');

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
