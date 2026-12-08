-- =====================================================================
-- Migration 10: small data fixes found in the full system test
-- The sample payments had receipt numbers that did not match their
-- payment_id, so a new payment could get a receipt number that already
-- existed. Now every receipt is UEP-R- plus the payment_id, like the
-- code in backend/paymentProcess.php makes them.
-- =====================================================================
USE `uep_db`;

-- Two steps so no two rows ever have the same receipt at the same time
UPDATE `payment` SET `receipt_no` = CONCAT('TMP-', `payment_id`);
UPDATE `payment` SET `receipt_no` = CONCAT('UEP-R-', LPAD(`payment_id`, 5, '0'));
