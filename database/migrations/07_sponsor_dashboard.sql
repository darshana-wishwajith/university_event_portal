-- Phase 7: sponsor dashboard (proposals, attachments and messages per proposal)
-- Run once on uep_db. Nothing is dropped, only new columns and rows are added.

-- Two more proposal states
INSERT INTO `approval_status` (`approval_status_id`, `approval_status_name`) VALUES
(4, 'withdrawn'),
(5, 'draft');

-- New proposals get their id automatically.
-- The column is used by a foreign key, so the check is switched off just for this change.
SET FOREIGN_KEY_CHECKS = 0;
ALTER TABLE `sponsorship_request` MODIFY `sponsorship_request_id` INT NOT NULL AUTO_INCREMENT;
SET FOREIGN_KEY_CHECKS = 1;

-- More details for each proposal (screen 06.03)
ALTER TABLE `sponsorship_request`
  MODIFY `sponsorship_request_desc` VARCHAR(1000) NOT NULL COMMENT 'What the sponsor offers',
  ADD COLUMN `sponsorship_type` VARCHAR(40) NOT NULL DEFAULT 'Cash sponsorship' AFTER `amount`,
  ADD COLUMN `return_request` VARCHAR(1000) NULL COMMENT 'What the sponsor asks in return' AFTER `sponsorship_type`,
  ADD COLUMN `attachment_path` VARCHAR(255) NULL AFTER `return_request`,
  ADD COLUMN `admin_note` VARCHAR(500) NULL COMMENT 'Reason the admin gives when approving or rejecting' AFTER `attachment_path`,
  ADD COLUMN `decided_at` DATETIME NULL AFTER `admin_note`;

-- Company name of a sponsor
ALTER TABLE `user` ADD COLUMN `organisation` VARCHAR(100) NULL AFTER `l_name`;

-- Messages can now belong to one proposal, and we remember if they were read
ALTER TABLE `chat_with_admin`
  MODIFY `message` VARCHAR(1000) NOT NULL,
  ADD COLUMN `sponsorship_id` INT NULL AFTER `chat_id`,
  ADD COLUMN `is_read` TINYINT NOT NULL DEFAULT 0,
  ADD KEY `fk_chat_sponsorship_idx` (`sponsorship_id`),
  ADD CONSTRAINT `fk_chat_sponsorship` FOREIGN KEY (`sponsorship_id`) REFERENCES `sponsorship` (`sponsorship_id`);

-- ---------- Sample data ----------
UPDATE `user` SET `organisation` = 'Lanka Tech Solutions' WHERE `email` = 'sponsor@uep.test';
UPDATE `user` SET `organisation` = 'Ceylon Fresh Foods' WHERE `email` = 'sponsor2@uep.test';

UPDATE `sponsorship_request` SET `sponsorship_type` = 'Cash sponsorship', `return_request` = 'Logo on posters and tickets, and a 5 minute talk at the opening.', `decided_at` = '2026-11-21 08:10:00' WHERE `sponsorship_request_id` = 1;
UPDATE `sponsorship_request` SET `sponsorship_type` = 'Prize sponsorship', `return_request` = 'Our name on the winners'' certificates.', `decided_at` = '2026-11-26 10:00:00' WHERE `sponsorship_request_id` = 2;
UPDATE `sponsorship_request` SET `sponsorship_type` = 'In-kind (goods)', `return_request` = 'A small stall near the pavilion.' WHERE `sponsorship_request_id` = 3;
UPDATE `sponsorship_request` SET `sponsorship_type` = 'In-kind (goods)', `return_request` = 'Brand banners on the stream overlay.' WHERE `sponsorship_request_id` = 4;
UPDATE `sponsorship_request` SET `sponsorship_type` = 'Cash sponsorship', `admin_note` = 'Alcohol promotion is not allowed at university events.', `decided_at` = '2026-12-02 09:30:00' WHERE `sponsorship_request_id` = 5;
UPDATE `sponsorship_request` SET `sponsorship_type` = 'Cash sponsorship', `return_request` = 'Logo on the bootcamp slides.', `decided_at` = '2026-08-30 11:00:00' WHERE `sponsorship_request_id` = 6;

-- A pending proposal for the first test sponsor, so every tab has something
INSERT INTO `sponsorship_request` (`sponsorship_request_id`, `sponsorship_request_desc`, `sponsorship_request_date_time`, `approval_status`, `amount`, `sponsorship_type`, `return_request`) VALUES
(7, 'Prize vouchers and two gaming laptops for the top teams of the Esports Valorant Cup.', NOW() - INTERVAL 3 DAY, 1, 60000.00, 'Prize sponsorship', 'Our logo on the tournament stream and a booth at the venue.');
INSERT INTO `sponsorship` (`user_email`, `event_event_id`, `sponsorship_request`) VALUES ('sponsor@uep.test', 9, 7);

-- Link the old chat to the TechNova proposal and mark it as read
UPDATE `chat_with_admin` SET `sponsorship_id` = 1, `is_read` = 1 WHERE `user_email` = 'sponsor@uep.test';
UPDATE `chat_with_admin` SET `sponsorship_id` = 3, `is_read` = 1 WHERE `user_email` = 'sponsor2@uep.test';

-- A short conversation about the new Esports proposal
INSERT INTO `chat_with_admin` (`user_email`, `admin_admin_email`, `sponsorship_id`, `sender`, `reciver`, `message`, `datetime`, `is_read`) VALUES
('sponsor@uep.test', 'admin@uep.test', 7, 'admin', 'sponsor', 'Thanks for the proposal! Could you also cover refreshments for the players?', NOW() - INTERVAL 2 DAY, 1),
('sponsor@uep.test', 'admin@uep.test', 7, 'sponsor', 'admin', 'Yes, we can add refreshments for about 80 players.', NOW() - INTERVAL 2 DAY + INTERVAL 3 HOUR, 1),
('sponsor@uep.test', 'admin@uep.test', 7, 'admin', 'sponsor', 'Great, I will take it to the committee this week.', NOW() - INTERVAL 1 DAY, 0);
