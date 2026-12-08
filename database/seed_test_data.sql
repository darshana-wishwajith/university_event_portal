-- =====================================================================
-- University Event Portal - test/seed data (local development only)
-- Context: Rajarata University of Sri Lanka, Mihintale
--
-- INSERT-only. Uses INSERT IGNORE so re-running it is harmless and it
-- never overwrites rows that already exist with the same key.
--
-- All seeded accounts use the test password:  Test@1234
-- The passwords are inserted as plain text. After seeding, run
--   D:\xampp\php\php.exe database\hashPasswords.php
-- to turn them into secure hashes (sign in only accepts hashes).
-- NOTE: the live schema has no event_image table / event.event_image_id
-- column, so event images are not seeded here. See fix_event_image.sql.
--
-- All seeded emails use the fake domain uep.test so no real person can
-- receive an OTP / email from the app.
-- =====================================================================

USE `uep_db`;
SET NAMES utf8mb4;
START TRANSACTION;

-- ---------------------------------------------------------------------
-- Lookup tables (IDs and names exactly as the PHP code expects them)
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `user_role` (`role_id`, `role_name`) VALUES
  (1, 'guest'),
  (2, 'internal student'),
  (3, 'external user'),
  (4, 'staff member'),
  (5, 'sponsor'),
  (6, 'admin'),
  (7, 'super admin');

INSERT IGNORE INTO `user_status` (`user_status_id`, `user_status_name`) VALUES
  (1, 'active'),
  (2, 'deactive');

INSERT IGNORE INTO `gender` (`gender_id`, `gender_name`) VALUES
  (1, 'male'),
  (2, 'female');

INSERT IGNORE INTO `approval_status` (`approval_status_id`, `approval_status_name`) VALUES
  (1, 'pending'),
  (2, 'approved'),
  (3, 'rejected');

INSERT IGNORE INTO `event_happening_status` (`event_happening_status_id`, `event_happening_status_name`) VALUES
  (1, 'upcoming'),
  (2, 'ongoing'),
  (3, 'past');

INSERT IGNORE INTO `event_participation_eligibilty` (`event_participation_eligibilty_id`, `event_participation_eligibilty_name`) VALUES
  (1, 'public'),
  (2, 'private');

INSERT IGNORE INTO `event_payment_status` (`event_payment_status_id`, `event_payment_status_name`) VALUES
  (1, 'free'),
  (2, 'paid');

INSERT IGNORE INTO `event_categories` (`category_id`, `category_name`) VALUES
  (1, 'Educational'),
  (2, 'Entertainment'),
  (3, 'Sport'),
  (4, 'E-Sport'),
  (5, 'Aesthetic');

INSERT IGNORE INTO `faculty` (`faculty_id`, `faculty_name`, `short_name`) VALUES
  (1, 'faculty of technology', 'tec'),
  (2, 'faculty of applied science', 'aps'),
  (3, 'faculty of social science & humanities', 'fssh'),
  (4, 'faculty of managment', 'fms'),
  (5, 'faculty of medicine & alied sciences', 'fmas'),
  (6, 'faculty of agriculture', 'foa');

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

INSERT IGNORE INTO `settings` (`setting_id`, `setting_name`, `setting_value`) VALUES
  (1, 'system_start', '2025-08-01 00:00:00');

-- ---------------------------------------------------------------------
-- Admins (admin table) - password Test@1234
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `admin` (`email`, `name`, `password`, `verification_code`, `user_role_id`) VALUES
  ('admin@uep.test',       'Nimal Rathnayake (Tech Admin)',  'Test@1234', NULL, 6),
  ('admin2@uep.test',      'Chamari Dissanayake (FMS Admin)','Test@1234', NULL, 6),
  ('superadmin@uep.test',  'Prof. Sunil Wijesinghe',         'Test@1234', NULL, 7);

-- ---------------------------------------------------------------------
-- Users (user table) - password Test@1234
-- role 2 internal student, 3 external user, 4 staff member, 5 sponsor
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `user` (`email`, `f_name`, `l_name`, `dob`, `whatsapp_number`, `password`, `gender_id`, `user_role_id`, `faculty_id`, `status_id`, `verification_code`, `department_id`) VALUES
  -- internal students
  ('student@uep.test',            'Kavindu',   'Perera',       '2002-03-14', '0712345601', 'Test@1234', 1, 2, 1, 1, NULL, 1),
  ('sachini.fernando@uep.test',   'Sachini',   'Fernando',     '2002-07-22', '0712345602', 'Test@1234', 2, 2, 1, 1, NULL, 1),
  ('tharindu.bandara@uep.test',   'Tharindu',  'Bandara',      '2001-11-05', '0712345603', 'Test@1234', 1, 2, 1, 1, NULL, 2),
  ('dilini.jayasuriya@uep.test',  'Dilini',    'Jayasuriya',   '2003-01-30', '0712345604', 'Test@1234', 2, 2, 1, 1, NULL, 5),
  ('ishara.madushan@uep.test',    'Ishara',    'Madushan',     '2002-09-18', '0712345605', 'Test@1234', 1, 2, 2, 1, NULL, 9),
  ('nethmi.wickramasinghe@uep.test','Nethmi',  'Wickramasinghe','2002-05-09','0712345606', 'Test@1234', 2, 2, 4, 1, NULL, 24),
  ('ravindu.herath@uep.test',     'Ravindu',   'Herath',       '2001-12-12', '0712345607', 'Test@1234', 1, 2, 3, 1, NULL, 11),
  ('hiruni.senanayake@uep.test',  'Hiruni',    'Senanayake',   '2003-04-03', '0712345608', 'Test@1234', 2, 2, 6, 1, NULL, 46),
  ('deactivated.student@uep.test','Pasindu',   'Gamage',       '2002-08-25', '0712345609', 'Test@1234', 1, 2, 1, 2, NULL, 3),
  -- external users
  ('external@uep.test',           'Malith',    'Gunawardena',  '1999-02-17', '0772345601', 'Test@1234', 1, 3, NULL, 1, NULL, NULL),
  ('anjali.silva@uep.test',       'Anjali',    'Silva',        '2000-10-08', '0772345602', 'Test@1234', 2, 3, NULL, 1, NULL, NULL),
  -- staff members
  ('staff@uep.test',              'Dr. Ruwan', 'Kumara',       '1985-06-21', '0702345601', 'Test@1234', 1, 4, 1, 1, NULL, 1),
  ('nadeesha.rajapaksha@uep.test','Ms. Nadeesha','Rajapaksha', '1990-03-11', '0702345602', 'Test@1234', 2, 4, 1, 1, NULL, 2),
  ('chathura.ekanayake@uep.test', 'Mr. Chathura','Ekanayake',  '1988-12-01', '0702345603', 'Test@1234', 1, 4, 4, 1, NULL, 23),
  -- sponsors
  ('sponsor@uep.test',            'Asela',     'Jayawardena',  '1980-09-14', '0112345601', 'Test@1234', 1, 5, NULL, 1, NULL, NULL),
  ('sponsor2@uep.test',           'Shalika',   'Mendis',       '1983-01-27', '0112345602', 'Test@1234', 2, 5, NULL, 1, NULL, NULL);

-- ---------------------------------------------------------------------
-- Events (today in this dataset = 2026-12-08)
-- payment 1 free / 2 paid; eligibility 1 public / 2 private;
-- happening 1 upcoming / 2 ongoing / 3 past;
-- category 1 Educational / 2 Entertainment / 3 Sport / 4 E-Sport / 5 Aesthetic
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `event` (`event_id`, `event_name`, `event_description`, `event_date`, `event_time`, `event_venue`, `event_payment_status`, `event_participation_eligibilty`, `event_happening_status`, `category_id`) VALUES
  (1,  'TechNova 2026 Innovation Expo',     'Annual exhibition of final-year student projects from the Faculty of Technology, open to industry partners and the public.', '2026-12-20', '09:00', 'Faculty of Technology, Mihintale', 1, 1, 1, 1),
  (2,  'RUSL Robotics Challenge Final',     'Final round of the inter-faculty line-following and sumo robot competition organised by the ICT department.',               '2026-12-15', '09:30', 'FoT Main Auditorium',               1, 1, 1, 2),
  (3,  'AI Research Symposium',             'Research presentations on machine learning in agriculture, healthcare and NLP for Sinhala and Tamil.',                      '2027-01-10', '13:30', 'FoT Lecture Hall 01',               1, 2, 1, 1),
  (4,  'Career Skills Workshop',            'CV writing, LinkedIn and mock interviews with HR leaders from Colombo IT companies. Faculty students only.',                 '2026-12-08', '10:00', 'Career Guidance Unit, Mihintale',   1, 2, 2, 1),
  (5,  'Inter-Faculty Cricket Encounter',   'Softball cricket tournament between the six faculties of Rajarata University.',                                             '2027-01-24', '08:00', 'University Grounds, Mihintale',     1, 1, 1, 3),
  (6,  'Annual Library Book Fair',          'Book sale and exchange with publishers from Colombo and Kandy. Entrance ticket includes a discount voucher.',               '2026-11-18', '10:00', 'Main Library, Mihintale',           2, 1, 3, 1),
  (7,  'Rajarata Research Week',            'Week-long showcase of postgraduate and staff research across all faculties.',                                                '2026-10-12', '09:00', 'Faculty of Applied Sciences',       1, 1, 3, 1),
  (8,  'Poster Design Competition',         'Digital poster competition on the theme Sustainable Rajarata. Winners displayed at the convocation.',                       '2026-11-02', '14:00', 'FSSH Art Studio',                   1, 2, 3, 5),
  (9,  'Esports Valorant Cup',              'Five-a-side Valorant tournament for registered university teams. Entry fee per player.',                                    '2027-02-07', '15:00', 'FoT Computer Lab 03',               2, 2, 1, 4),
  (10, 'Kadapatha Film Night',              'Screening and review of award-winning Sri Lankan short films with a Q&A with the directors.',                              '2026-12-27', '18:30', 'Open Air Theatre, Mihintale',       2, 1, 1, 2),
  (11, 'Data Science Bootcamp',             'Two-day hands-on bootcamp on Python, pandas and dashboards. Laptops required.',                                             '2026-09-20', '09:00', 'FoT Computer Lab 01',               2, 2, 3, 1),
  (12, 'Vesak Lantern Exhibition',          'Display of handmade Vesak lanterns by student societies.',                                                                  '2026-05-23', '19:00', 'Faculty of Management Premises',    1, 1, 3, 5),
  (13, 'Food Technology Expo',              'Product launches and tasting stalls by Food Technology undergraduates.',                                                    '2027-03-05', '10:00', 'FoT Food Processing Lab',           1, 1, 1, 1),
  (14, 'Faculty Sports Meet 2026',          'Track and field events for all faculty students with medals for winners.',                                                  '2026-08-15', '07:30', 'University Grounds, Mihintale',     1, 2, 3, 3);

-- ---------------------------------------------------------------------
-- Registrations (user_email, event) and tickets
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `event_registration` (`user_email`, `event_event_id`, `registered_date`) VALUES
  ('student@uep.test',             1,  '2026-12-01'),
  ('student@uep.test',             2,  '2026-12-02'),
  ('student@uep.test',             4,  '2026-12-03'),
  ('student@uep.test',             6,  '2026-11-10'),
  ('student@uep.test',             7,  '2026-10-01'),
  ('student@uep.test',             11, '2026-09-05'),
  ('sachini.fernando@uep.test',    1,  '2026-12-02'),
  ('sachini.fernando@uep.test',    3,  '2026-12-04'),
  ('sachini.fernando@uep.test',    8,  '2026-10-20'),
  ('tharindu.bandara@uep.test',    2,  '2026-12-03'),
  ('tharindu.bandara@uep.test',    5,  '2026-12-05'),
  ('tharindu.bandara@uep.test',    14, '2026-08-01'),
  ('dilini.jayasuriya@uep.test',   13, '2026-12-06'),
  ('dilini.jayasuriya@uep.test',   12, '2026-05-10'),
  ('ishara.madushan@uep.test',     9,  '2026-12-07'),
  ('ishara.madushan@uep.test',     11, '2026-09-10'),
  ('nethmi.wickramasinghe@uep.test',6, '2026-11-12'),
  ('ravindu.herath@uep.test',      7,  '2026-10-05'),
  ('hiruni.senanayake@uep.test',   12, '2026-05-15'),
  ('external@uep.test',            1,  '2026-12-04'),
  ('external@uep.test',            10, '2026-12-05'),
  ('external@uep.test',            6,  '2026-11-15'),
  ('anjali.silva@uep.test',        10, '2026-12-06'),
  ('anjali.silva@uep.test',        7,  '2026-10-08'),
  ('staff@uep.test',               3,  '2026-12-01'),
  ('staff@uep.test',               7,  '2026-09-30');

INSERT IGNORE INTO `event_ticket` (`event_ticket_id`, `ticket_user_id`, `ticket_event_id`, `ticket_issued_date_time`, `ticket_validity`) VALUES
  (1,  'student@uep.test',             1,  '2026-12-01 10:15:00', 1),
  (2,  'student@uep.test',             2,  '2026-12-02 11:20:00', 1),
  (3,  'student@uep.test',             4,  '2026-12-03 09:05:00', 1),
  (4,  'student@uep.test',             6,  '2026-11-10 16:40:00', 0),
  (5,  'student@uep.test',             7,  '2026-10-01 08:30:00', 0),
  (6,  'student@uep.test',             11, '2026-09-05 14:10:00', 0),
  (7,  'sachini.fernando@uep.test',    1,  '2026-12-02 12:00:00', 1),
  (8,  'sachini.fernando@uep.test',    3,  '2026-12-04 13:45:00', 1),
  (9,  'tharindu.bandara@uep.test',    2,  '2026-12-03 15:30:00', 1),
  (10, 'tharindu.bandara@uep.test',    5,  '2026-12-05 10:10:00', 1),
  (11, 'ishara.madushan@uep.test',     9,  '2026-12-07 19:25:00', 1),
  (12, 'nethmi.wickramasinghe@uep.test',6, '2026-11-12 10:00:00', 0),
  (13, 'external@uep.test',            1,  '2026-12-04 09:00:00', 1),
  (14, 'external@uep.test',            10, '2026-12-05 20:15:00', 1),
  (15, 'external@uep.test',            6,  '2026-11-15 11:11:00', 0),
  (16, 'anjali.silva@uep.test',        10, '2026-12-06 18:00:00', 1),
  (17, 'staff@uep.test',               3,  '2026-12-01 08:45:00', 1);

-- ---------------------------------------------------------------------
-- Feedback (on past/ongoing events) - approval 1 pending / 2 approved / 3 rejected
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `event_feedback` (`event_feedback_id`, `Added_datetime`, `feedback_content`, `Likes`, `Dislikes`, `event_feedbackcol`, `approval_status`, `event`, `user`) VALUES
  (1,  '2026-11-19 09:12:00', 'Great collection of IT and engineering books at good prices. Please extend it to two days next year.', 14, 1, NULL, 2, 6,  'student@uep.test'),
  (2,  '2026-11-19 17:40:00', 'Well organised, but the queue at the entrance was long.',                                               6,  2, NULL, 2, 6,  'external@uep.test'),
  (3,  '2026-10-13 10:05:00', 'The poster sessions on smart agriculture were really inspiring.',                                       21, 0, NULL, 2, 7,  'ravindu.herath@uep.test'),
  (4,  '2026-10-14 08:30:00', 'Sound system in the hall needs improvement.',                                                            3,  4, NULL, 1, 7,  'anjali.silva@uep.test'),
  (5,  '2026-11-03 12:00:00', 'Loved the theme. Judges gave very useful feedback.',                                                     9,  0, NULL, 2, 8,  'sachini.fernando@uep.test'),
  (6,  '2026-09-22 18:20:00', 'Bootcamp was excellent, the pandas session was the highlight!',                                         17, 1, NULL, 2, 11, 'ishara.madushan@uep.test'),
  (7,  '2026-09-22 19:00:00', 'Too fast for beginners, please share the notebooks beforehand.',                                        5,  3, NULL, 1, 11, 'student@uep.test'),
  (8,  '2026-05-24 07:45:00', 'Beautiful lanterns, the FoA society deserves the first prize.',                                          25, 0, NULL, 2, 12, 'hiruni.senanayake@uep.test'),
  (9,  '2026-05-24 09:10:00', 'This event was a waste of time.',                                                                        0,  7, NULL, 3, 12, 'dilini.jayasuriya@uep.test'),
  (10, '2026-08-16 08:00:00', 'Fantastic sports meet. Congratulations to the FoT team!',                                                12, 1, NULL, 2, 14, 'tharindu.bandara@uep.test'),
  (11, '2026-12-08 12:30:00', 'Mock interviews were very helpful. Thank you Career Guidance Unit.',                                     4,  0, NULL, 1, 4,  'student@uep.test');

-- ---------------------------------------------------------------------
-- Media gallery (one gallery per past event) and album items
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `media_gallery` (`media_gallery_id`, `event`) VALUES
  (1, 6),
  (2, 7),
  (3, 8),
  (4, 11),
  (5, 12),
  (6, 14);

INSERT IGNORE INTO `media_album` (`media_album_id`, `media_albumcol`, `media_gallery`, `image_path`, `video_path`) VALUES
  (1,  'Book fair opening',        1, 'assets/Uploads/EventCard/book.jpg',                        NULL),
  (2,  'Research week posters',    2, 'assets/Uploads/EventCard/res 1.jpg',                       NULL),
  (3,  'Keynote session',          2, 'assets/Uploads/EventCard/reaserch.png',                    NULL),
  (4,  'Winning posters',          3, 'assets/Uploads/EventCard/Poster-Competition-768x1086.png', NULL),
  (5,  'Bootcamp lab session',     4, 'assets/Uploads/EventCard/AI reaserch.jpg',                 NULL),
  (6,  'Lantern display',          5, 'assets/Event_Images/event_img_placeholder.png',            NULL),
  (7,  'Opening parade',           6, 'assets/Uploads/EventCard/cricket.jpg',                     NULL),
  (8,  '100m final (video)',       6, NULL,                                                       'assets/Uploads/Videos/100m_final.mp4');

-- ---------------------------------------------------------------------
-- Sponsorship requests and sponsorships
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `sponsorship_request` (`sponsorship_request_id`, `sponsorship_request_desc`, `sponsorship_request_date_time`, `approval_status`) VALUES
  (1, 'Gold sponsorship for TechNova 2026: LKR 250,000 plus branded banners and a product stall.',  '2026-11-20 10:30:00', 2),
  (2, 'Prize sponsorship for the Robotics Challenge Final: LKR 100,000 for the top three teams.',   '2026-11-25 14:15:00', 2),
  (3, 'Refreshments for the Inter-Faculty Cricket Encounter.',                                     '2026-12-03 09:00:00', 1),
  (4, 'Gaming peripherals and prize vouchers for the Esports Valorant Cup.',                       '2026-12-05 16:45:00', 1),
  (5, 'Sponsorship for Kadapatha Film Night in exchange for alcohol brand promotion.',             '2026-12-01 11:00:00', 3),
  (6, 'Silver sponsorship for the Data Science Bootcamp: LKR 75,000.',                             '2026-08-28 13:20:00', 2);

INSERT IGNORE INTO `sponsorship` (`sponsorship_id`, `user_email`, `event_event_id`, `sponsorship_request`) VALUES
  (1, 'sponsor@uep.test',  1,  1),
  (2, 'sponsor@uep.test',  2,  2),
  (3, 'sponsor2@uep.test', 5,  3),
  (4, 'sponsor2@uep.test', 9,  4),
  (5, 'sponsor@uep.test',  10, 5),
  (6, 'sponsor2@uep.test', 11, 6);

-- ---------------------------------------------------------------------
-- Sponsor <-> admin chat
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `chat_with_admin` (`chat_id`, `user_email`, `admin_admin_email`, `sender`, `reciver`, `message`, `datetime`) VALUES
  (1, 'sponsor@uep.test',  'admin@uep.test', 'sponsor', 'admin',   'Hello, we would like to sponsor TechNova 2026. What packages are available?', '2026-11-18 09:00:00'),
  (2, 'sponsor@uep.test',  'admin@uep.test', 'admin',   'sponsor', 'Thank you! We offer Gold, Silver and Bronze packages. I will send the details.', '2026-11-18 09:20:00'),
  (3, 'sponsor@uep.test',  'admin@uep.test', 'sponsor', 'admin',   'Great, we have submitted a Gold sponsorship request.', '2026-11-20 10:35:00'),
  (4, 'sponsor@uep.test',  'admin@uep.test', 'admin',   'sponsor', 'Your request has been approved. Welcome aboard!', '2026-11-21 08:10:00'),
  (5, 'sponsor2@uep.test', 'admin2@uep.test','sponsor', 'admin',   'Can we place a stall at the cricket encounter?', '2026-12-03 09:05:00'),
  (6, 'sponsor2@uep.test', 'admin2@uep.test','admin',   'sponsor', 'Yes, near the pavilion. Your request is under review.', '2026-12-03 11:30:00');

COMMIT;
