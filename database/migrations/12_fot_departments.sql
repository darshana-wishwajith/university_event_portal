-- Departments of the Faculty of Technology with their short codes and degree programmes.
-- Source: fot.rjt.ac.lk (undergraduate degree programmes)

-- New columns for the short code and the degree each department offers
ALTER TABLE `department`
    ADD COLUMN `short_name` VARCHAR(10) NULL AFTER `department_name`,
    ADD COLUMN `degree_programme` VARCHAR(150) NULL AFTER `short_name`;

-- The 5 departments already exist (ids 1 to 5), so only fix their names and fill the new columns.
-- Names use & because the pages show them with ucwords()
UPDATE `department` SET `department_name` = 'information & communication technology', `short_name` = 'ICT',
    `degree_programme` = 'Bachelor of Information and Communication Technology Honours' WHERE `department_id` = 1;
UPDATE `department` SET `department_name` = 'electrical & electronic technology', `short_name` = 'EET',
    `degree_programme` = 'Bachelor of Engineering Technology Honours in Electrical and Electronic Technology' WHERE `department_id` = 2;
UPDATE `department` SET `department_name` = 'materials technology', `short_name` = 'MTT',
    `degree_programme` = 'Bachelor of Engineering Technology Honours in Materials Technology' WHERE `department_id` = 3;
UPDATE `department` SET `department_name` = 'bioprocess technology', `short_name` = 'BPT',
    `degree_programme` = 'Bachelor of Biosystems Technology Honours in Bioprocess Technology' WHERE `department_id` = 4;
UPDATE `department` SET `department_name` = 'food technology', `short_name` = 'FDT',
    `degree_programme` = 'Bachelor of Biosystems Technology Honours in Food Technology' WHERE `department_id` = 5;
