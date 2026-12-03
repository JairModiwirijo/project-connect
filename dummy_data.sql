-- ================================================
--  Project Connect — Dummy Data Seed
--  Run this in phpMyAdmin or MySQL terminal:
--    mysql -u root project_connect < dummy_data.sql
--
--  Password for ALL accounts: 123456
--  (hashed with bcrypt, Laravel-compatible)
-- ================================================

-- Make sure you're using the right database
USE project_connect;

-- ------------------------------------------------
-- 1. USERS  (company contact people)
-- ------------------------------------------------
INSERT INTO `user` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Laura de Vries',    'laura@techflow.nl',      '$2y$12$YsIBn0U3Vz5xI7AuQGM9b.wZq7bkXoE8N5ZGp1Rk3JiO1Tl8KXnKy', 'company', NOW(), NOW()),
(2, 'Mark Jansen',       'mark@greenlabsco.nl',    '$2y$12$YsIBn0U3Vz5xI7AuQGM9b.wZq7bkXoE8N5ZGp1Rk3JiO1Tl8KXnKy', 'company', NOW(), NOW()),
(3, 'Sophie Bakker',     'sophie@novabuild.nl',    '$2y$12$YsIBn0U3Vz5xI7AuQGM9b.wZq7bkXoE8N5ZGp1Rk3JiO1Tl8KXnKy', 'company', NOW(), NOW()),
(4, 'Daan Vermeer',      'daan@pixelraft.nl',      '$2y$12$YsIBn0U3Vz5xI7AuQGM9b.wZq7bkXoE8N5ZGp1Rk3JiO1Tl8KXnKy', 'company', NOW(), NOW()),
(5, 'Emma van den Berg', 'emma@clearwaterdata.nl', '$2y$12$YsIBn0U3Vz5xI7AuQGM9b.wZq7bkXoE8N5ZGp1Rk3JiO1Tl8KXnKy', 'company', NOW(), NOW());

-- NOTE: The bcrypt hash above = "123456"
-- If it doesn't match, generate a fresh one with:
--   php artisan tinker
--   echo Hash::make('123456');
-- Then replace all 5 password values with your output.

-- ------------------------------------------------
-- 2. COMPANIES
-- ------------------------------------------------
INSERT INTO `company` (`id`, `user_id`, `company_name`, `description`, `email`, `phone`, `website`, `city`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'TechFlow Solutions',  'We build scalable SaaS platforms for logistics companies across Europe. Our team of 40 engineers loves working with students on real problems.', 'contact@techflow.nl',      '+31 20 123 4567', 'https://techflow.nl',      'Amsterdam',   'approved', NOW(), NOW()),
(2, 2, 'Green Labs Co.',      'Sustainability-driven R&D lab. We develop biodegradable packaging and circular-economy tooling. Students work directly with our scientists.', 'hello@greenlabsco.nl',     '+31 10 234 5678', 'https://greenlabsco.nl',   'Rotterdam',   'approved', NOW(), NOW()),
(3, 3, 'NovaBuild Studio',   'Architecture and interior design studio specialising in residential projects. We love pairing design students with live client briefs.',        'studio@novabuild.nl',      '+31 30 345 6789', 'https://novabuild.nl',     'Utrecht',     'approved', NOW(), NOW()),
(4, 4, 'PixelRaft Creative', 'Digital agency creating brand identities, websites, and motion graphics. Fast-paced, collaborative, always learning.',                         'work@pixelraft.nl',        '+31 40 456 7890', 'https://pixelraft.nl',     'Eindhoven',   'pending',  NOW(), NOW()),
(5, 5, 'ClearWater Data',    'Data analytics consultancy. We turn messy datasets into boardroom-ready insights. Students help us build dashboards and ML pipelines.',        'jobs@clearwaterdata.nl',   '+31 50 567 8901', 'https://clearwaterdata.nl','Groningen',   'approved', NOW(), NOW());

-- ------------------------------------------------
-- 3. STUDENTS
-- ------------------------------------------------
INSERT INTO `student` (`id`, `first_name`, `last_name`, `email`, `study`, `created_at`, `updated_at`) VALUES
(1, 'Finn',     'Hoekstra',   'finn.hoekstra@student.hva.nl',    'Software Engineering',      NOW(), NOW()),
(2, 'Noor',     'Smits',      'noor.smits@student.hro.nl',       'Communication & Media',     NOW(), NOW()),
(3, 'Luuk',     'Postma',     'luuk.postma@student.tue.nl',      'Industrial Design',         NOW(), NOW()),
(4, 'Aisha',    'El Arabi',   'aisha.elarabi@student.vu.nl',     'Data Science',              NOW(), NOW()),
(5, 'Tim',      'Meijer',     'tim.meijer@student.hva.nl',       'Software Engineering',      NOW(), NOW()),
(6, 'Julia',    'Brouwer',    'julia.brouwer@student.hro.nl',    'Graphic Design',            NOW(), NOW()),
(7, 'Sander',   'de Graaf',   'sander.degraaf@student.rug.nl',   'Business Administration',   NOW(), NOW()),
(8, 'Yasmin',   'Khalid',     'yasmin.khalid@student.uu.nl',     'Environmental Sciences',    NOW(), NOW());

-- ------------------------------------------------
-- 4. ASSIGNMENTS
-- ------------------------------------------------
INSERT INTO `assignment` (`id`, `company_id`, `title`, `description`, `is_published`, `created_at`, `updated_at`) VALUES
-- TechFlow Solutions
(1, 1, 'Frontend Developer Intern',   'Build and improve the dashboard UI for our core SaaS product. You will work with React, TypeScript and Figma designs provided by our UX team.',                    1, NOW(), NOW()),
(2, 1, 'Backend API Project',         'Design and document a new REST API module for our shipment-tracking service. Stack: Laravel + MySQL. Mentor assigned from day one.',                              1, NOW(), NOW()),
(3, 1, 'Data Pipeline Research',      'Research and prototype a real-time data pipeline using Apache Kafka. Produce a written report and a working proof of concept.',                                    0, NOW(), NOW()),
-- Green Labs Co.
(4, 2, 'Packaging Sustainability Audit', 'Analyse our current packaging line and produce a lifecycle-assessment report with actionable recommendations. No prior chemistry degree required.',            1, NOW(), NOW()),
(5, 2, 'Circular Economy Dashboard',  'Build a simple web dashboard that tracks material reuse rates across our three production sites. Python + Streamlit preferred.',                                   1, NOW(), NOW()),
-- NovaBuild Studio
(6, 3, 'Residential Interior Project','Join an active residential project as a junior designer. Create mood boards, material selections, and client presentation decks under supervision.',               1, NOW(), NOW()),
(7, 3, '3D Visualisation Sprint',     'Model and render three rooms from an approved floor plan using SketchUp and Enscape. Delivered renders will be used in real client proposals.',                   0, NOW(), NOW()),
-- PixelRaft Creative
(8, 4, 'Brand Identity Redesign',     'Assist the creative director in a full rebrand for a local food-and-drink client. Deliverables include logo system, colour palette, and brand guidelines PDF.',  1, NOW(), NOW()),
-- ClearWater Data
(9, 5, 'ML Churn Prediction Model',   'Train and validate a churn-prediction model on anonymised subscription data. Present findings and a live demo to the analytics team.',                            1, NOW(), NOW()),
(10,5, 'BI Dashboard — Sales Ops',    'Design and build a Power BI dashboard for the sales operations team. Data is already cleaned; your job is insight and storytelling.',                            1, NOW(), NOW());

-- ------------------------------------------------
-- 5. APPLICATIONS
-- ------------------------------------------------
INSERT INTO `application` (`id`, `student_id`, `assignment_id`, `motivation`, `status`, `created_at`, `updated_at`) VALUES
-- Assignment 1 (Frontend Dev @ TechFlow)
(1,  1, 1, 'I have been building React apps for two years and would love to apply my skills to a real product. TechFlow''s focus on logistics genuinely interests me.',               'pending',  DATE_SUB(NOW(), INTERVAL 5 DAY),  DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2,  5, 1, 'Frontend is my passion. I completed a Vue.js course last semester and I am ready to level up with a professional team.',                                                   'accepted', DATE_SUB(NOW(), INTERVAL 3 DAY),  DATE_SUB(NOW(), INTERVAL 1 DAY)),

-- Assignment 2 (Backend API @ TechFlow)
(3,  1, 2, 'I use Laravel daily and have built three personal API projects. This sounds like the perfect challenge to grow further.',                                                   'pending',  DATE_SUB(NOW(), INTERVAL 7 DAY),  DATE_SUB(NOW(), INTERVAL 7 DAY)),
(4,  4, 2, 'My data science background means I think a lot about clean data contracts — I''d love to bring that perspective to API design.',                                           'rejected', DATE_SUB(NOW(), INTERVAL 6 DAY),  DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- Assignment 4 (Sustainability Audit @ Green Labs)
(5,  8, 4, 'I am studying Environmental Sciences and life-cycle assessment is exactly what my thesis covers. This assignment aligns perfectly.',                                       'accepted', DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY)),
(6,  7, 4, 'Business and sustainability often clash — I want to learn how a company like Green Labs balances both.',                                                                    'pending',  DATE_SUB(NOW(), INTERVAL 4 DAY),  DATE_SUB(NOW(), INTERVAL 4 DAY)),

-- Assignment 5 (Dashboard @ Green Labs)
(7,  4, 5, 'I built a Streamlit dashboard last semester for a waste-reduction project. I can hit the ground running here.',                                                            'accepted', DATE_SUB(NOW(), INTERVAL 8 DAY),  DATE_SUB(NOW(), INTERVAL 3 DAY)),

-- Assignment 6 (Interior Project @ NovaBuild)
(8,  3, 6, 'I am in my third year of Industrial Design and have completed two residential concept projects. I work quickly in SketchUp and love material research.',                   'pending',  DATE_SUB(NOW(), INTERVAL 2 DAY),  DATE_SUB(NOW(), INTERVAL 2 DAY)),
(9,  6, 6, 'Graphic design and interior styling overlap a lot — especially in client presentations. I''d bring strong visual communication skills to this project.',                   'pending',  DATE_SUB(NOW(), INTERVAL 1 DAY),  DATE_SUB(NOW(), INTERVAL 1 DAY)),

-- Assignment 8 (Brand Identity @ PixelRaft)
(10, 6, 8, 'I have rebranded two student-society clients and would love to do the same at a professional agency. My portfolio is ready to share.',                                     'pending',  DATE_SUB(NOW(), INTERVAL 3 DAY),  DATE_SUB(NOW(), INTERVAL 3 DAY)),
(11, 2, 8, 'Communication and visual identity are deeply linked. I study both and I''d bring a strategic layer to the creative work.',                                                  'accepted', DATE_SUB(NOW(), INTERVAL 9 DAY),  DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- Assignment 9 (ML Model @ ClearWater)
(12, 4, 9, 'Churn prediction is literally what my data science elective covered. I am comfortable with Python, scikit-learn, and presenting findings to non-technical audiences.',     'pending',  DATE_SUB(NOW(), INTERVAL 6 DAY),  DATE_SUB(NOW(), INTERVAL 6 DAY)),
(13, 5, 9, 'I want to move from frontend to full-stack data work. This project is the bridge I need.',                                                                                 'rejected', DATE_SUB(NOW(), INTERVAL 5 DAY),  DATE_SUB(NOW(), INTERVAL 1 DAY)),

-- Assignment 10 (BI Dashboard @ ClearWater)
(14, 7, 10,'I used Power BI for my business internship last year. Building a sales operations dashboard is something I can do well and learn from.',                                    'accepted', DATE_SUB(NOW(), INTERVAL 12 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY)),
(15, 4, 10,'Data storytelling is where my interest lies. I have been practising with Power BI and Tableau and this feels like the right environment to grow.',                         'pending',  DATE_SUB(NOW(), INTERVAL 2 DAY),  DATE_SUB(NOW(), INTERVAL 2 DAY));

-- ------------------------------------------------
-- QUICK SUMMARY
-- ------------------------------------------------
-- Users / login accounts (all password: 123456):
--   laura@techflow.nl       → company_id 1 (TechFlow Solutions)
--   mark@greenlabsco.nl     → company_id 2 (Green Labs Co.)
--   sophie@novabuild.nl     → company_id 3 (NovaBuild Studio)
--   daan@pixelraft.nl       → company_id 4 (PixelRaft Creative)
--   emma@clearwaterdata.nl  → company_id 5 (ClearWater Data)
--
-- 10 assignments (8 published, 2 draft)
-- 15 applications across 8 students
-- ------------------------------------------------
