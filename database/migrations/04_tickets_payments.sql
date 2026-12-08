-- Phase 4: event registration, payment and tickets
-- Run once on uep_db. Nothing is dropped.

-- Every ticket gets a short code that is printed under the QR code (for example UEP-2026-00018)
ALTER TABLE `event_ticket` ADD COLUMN `ticket_code` VARCHAR(20) NULL AFTER `event_ticket_id`;
UPDATE `event_ticket` SET `ticket_code` = CONCAT('UEP-', YEAR(`ticket_issued_date_time`), '-', LPAD(`event_ticket_id`, 5, '0'));
ALTER TABLE `event_ticket` MODIFY `ticket_code` VARCHAR(20) NOT NULL, ADD UNIQUE KEY `ticket_code_UNIQUE` (`ticket_code`);

-- Remember which registrations already got the "event is tomorrow" email
ALTER TABLE `event_registration` ADD COLUMN `reminder_sent` TINYINT NOT NULL DEFAULT 0 AFTER `status`;

-- Payments for paid events (the payment is simulated, no real money is taken)
CREATE TABLE `payment` (
  `payment_id` INT NOT NULL AUTO_INCREMENT,
  `receipt_no` VARCHAR(20) NOT NULL,
  `user_email` VARCHAR(100) NOT NULL,
  `event_id` INT NOT NULL,
  `ticket_price` DECIMAL(10,2) NOT NULL,
  `service_fee` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `total` DECIMAL(10,2) NOT NULL,
  `method` VARCHAR(20) NOT NULL COMMENT 'card, wallet or bank',
  `status` VARCHAR(20) NOT NULL COMMENT 'paid or refunded',
  `paid_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `receipt_no_UNIQUE` (`receipt_no`),
  KEY `fk_payment_user_idx` (`user_email`),
  KEY `fk_payment_event_idx` (`event_id`),
  CONSTRAINT `fk_payment_user` FOREIGN KEY (`user_email`) REFERENCES `user` (`email`),
  CONSTRAINT `fk_payment_event` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Sample payments for the paid events that test users already registered for
INSERT INTO `payment` (`receipt_no`, `user_email`, `event_id`, `ticket_price`, `service_fee`, `total`, `method`, `status`, `paid_at`)
SELECT CONCAT('UEP-R-', LPAD(t.`event_ticket_id`, 5, '0')), r.`user_email`, r.`event_event_id`, e.`ticket_price`, 20, e.`ticket_price` + 20, 'card', 'paid', t.`ticket_issued_date_time`
FROM `event_registration` r
INNER JOIN `event` e ON r.`event_event_id` = e.`event_id`
INNER JOIN `event_ticket` t ON t.`ticket_user_id` = r.`user_email` AND t.`ticket_event_id` = r.`event_event_id`
WHERE e.`event_payment_status` = 2;

-- Some sample registrations had no ticket: give each one a ticket
INSERT INTO `event_ticket` (`ticket_code`, `ticket_user_id`, `ticket_event_id`, `ticket_issued_date_time`, `ticket_validity`)
SELECT CONCAT('UEP-', YEAR(r.`registered_date`), '-T', LPAD(r.`event_event_id`, 2, '0'), SUBSTRING(MD5(r.`user_email`), 1, 4)), r.`user_email`, r.`event_event_id`, CONCAT(r.`registered_date`, ' 09:00:00'), 1
FROM `event_registration` r
WHERE NOT EXISTS (SELECT 1 FROM `event_ticket` t WHERE t.`ticket_user_id` = r.`user_email` AND t.`ticket_event_id` = r.`event_event_id`);
