-- Bayloom database for Group 4 (COS10026 Project Part 2)
-- Import this file in phpMyAdmin. It creates the database and all 4 tables.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS bayloom_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE bayloom_db;

-- Remove old copies of the tables so the file can be imported again
DROP TABLE IF EXISTS eoi;
DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS about;

-- Manager accounts (Hassan). Passwords are stored as hashes. The last two columns are for the login lockout.
-- Login: username admin, password admin
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    failed_attempts INT DEFAULT 0,
    locked_until INT DEFAULT 0
);

INSERT INTO users (username, password) VALUES
('admin', '$2y$10$CQ6BOT/sxPw8yNXMJ3tBz.I.HpIiDC3ANzudNDZeyGkcbzSMZ5vB6');

-- Job descriptions shown on the Jobs page (Rayyan)
CREATE TABLE jobs (
    job_ref CHAR(5) PRIMARY KEY,
    title VARCHAR(50) NOT NULL,
    category VARCHAR(30) NOT NULL,
    summary TEXT NOT NULL,
    employment VARCHAR(60) NOT NULL,
    salary VARCHAR(40) NOT NULL,
    reports_to VARCHAR(40) NOT NULL,
    duties TEXT NOT NULL,
    essential TEXT NOT NULL,
    preferable TEXT NOT NULL
);

INSERT INTO jobs (job_ref, title, category, summary, employment, salary, reports_to, duties, essential, preferable) VALUES
('ED101', 'Web Developer', 'Development', 'Build clear, responsive learning pages that help students access lessons and teachers share useful resources.', 'Full time · Melbourne / Hybrid', 'AUD 80,000–95,000', 'Development Lead', '<li>Build and maintain accessible pages for our learning platform.</li><li>Turn design layouts into responsive HTML and CSS.</li><li>Test forms and navigation across different devices.</li><li>Work with designers and educators to improve the learning experience.</li>', '<li>Knowledge of semantic HTML, CSS and responsive layouts.</li><li>Understanding of keyboard access, readable content and labelled forms.</li><li>Ability to explain ideas clearly and work as part of a team.</li><li>Careful problem-solving and a willingness to learn.</li>', '<li>Experience using Git to track and share changes.</li><li>Previous coursework or projects involving learning platforms.</li>'),
('ED102', 'UI/UX Designer', 'Design', 'Design simple, welcoming digital experiences that help students and teachers find what they need with confidence.', 'Full time · Melbourne / Hybrid', 'AUD 75,000–90,000', 'Design Lead', '<li>Create wireframes and page layouts for learning tools.</li><li>Improve navigation, readability and the steps in everyday tasks.</li><li>Listen to feedback from learners and teachers.</li><li>Work with developers to turn designs into usable pages.</li>', '<li>Understanding of layout, typography and visual hierarchy.</li><li>Awareness of accessible and inclusive interface design.</li><li>A portfolio of design work, including coursework or personal projects.</li><li>Strong communication, teamwork and problem-solving skills.</li>', '<li>Experience making wireframes or prototypes in a design tool.</li><li>An interest in user research and educational technology.</li>');

-- Expressions of interest (applications) from the Apply page (Zayan)
CREATE TABLE eoi (
    EOInumber INT AUTO_INCREMENT PRIMARY KEY,
    job_ref CHAR(5) NOT NULL,
    first_name VARCHAR(20) NOT NULL,
    last_name VARCHAR(20) NOT NULL,
    dob VARCHAR(10) NOT NULL,
    gender VARCHAR(6) NOT NULL,
    street_address VARCHAR(40) NOT NULL,
    suburb VARCHAR(40) NOT NULL,
    state VARCHAR(3) NOT NULL,
    postcode CHAR(4) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(12) NOT NULL,
    skill_communication BOOLEAN,
    skill_teamwork BOOLEAN,
    skill_problem_solving BOOLEAN,
    skill_digital BOOLEAN,
    other_skills TEXT,
    status ENUM('New', 'Current', 'Final') DEFAULT 'New'
);

INSERT INTO eoi (job_ref, first_name, last_name, dob, gender, street_address, suburb, state, postcode, email, phone, skill_communication, skill_teamwork, skill_problem_solving, skill_digital, other_skills, status) VALUES
('ED101', 'Sara', 'Lee', '14/03/2001', 'Female', '12 King Street', 'Hawthorn', 'VIC', '3122', 'sara.lee@example.com', '0412345678', 1, 1, 1, 0, 'PHP and MySQL', 'New'),
('ED102', 'Max', 'Brown', '02/11/1999', 'Male', '5 Ocean Road', 'Bondi', 'NSW', '2026', 'max.brown@example.com', '0498765432', 1, 0, 1, 1, '', 'Current'),
('ED101', 'Lina', 'Haddad', '21/07/2002', 'Female', '8 Park Avenue', 'Southbank', 'VIC', '3006', 'lina.haddad@example.com', '0433221100', 1, 1, 0, 1, 'Figma', 'New');

-- Member details and fun facts for the About page (Asad and Joud)
CREATE TABLE about (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(50) NOT NULL,
    student_id VARCHAR(10) NOT NULL,
    page_role VARCHAR(50) NOT NULL,
    part1_work TEXT NOT NULL,
    part2_work TEXT NOT NULL,
    quote TEXT,
    translation TEXT,
    dream_job VARCHAR(50),
    snack VARCHAR(30),
    hometown VARCHAR(60)
);

INSERT INTO about (full_name, student_id, page_role, part1_work, part2_work, quote, translation, dream_job, snack, hometown) VALUES
('Hassan Abbas', '106689188', 'Home page, shared files, login and EOI lists', 'I designed the Bayloom logo and built the Home page layout using HTML and CSS. The page uses semantic structure, inline-block columns, a services table with a merged cell, a GET search form, SVG icons, hover and focus effects, and a media query for phones. I also created the shared header and footer so all our pages match.', 'I created settings.php and the shared header.inc, nav.inc and footer.inc files, and converted the Home page to index.php. I made the users table with a hashed admin password and wrote login.php using a prepared statement and password_verify(). On the manage page I wrote the log out code, the sort field, List all EOIs and List by applicant name. My extra feature is a login lockout: after 3 wrong passwords the account is locked for 5 minutes, using two new columns in the users table.', 'جہانِ تازہ کی افکارِ تازہ سے ہے نمود کہ سنگ و خشت سے ہوتے نہیں جہاں پیدا', 'A new world is born from new ideas, because worlds are not created from stone and brick.', 'Blockchain Developer', 'Red Bull', 'Wakra/Islamabad'),
('Rayyan', '106949219', 'Jobs page, job search and EOIs by job', 'I wrote and designed the HTML for the Jobs page, while also researching the necessary information for the web developer and web designer jobs. I also suggested the initial brand name and logo ideas before they were changed for a more fitting design.', 'I created the jobs table with all the details from our Part 1 jobs page and converted the Jobs page to jobs.php, so every job loads from the database. I built search.php, which uses a GET form and a LIKE query to search jobs, and on the manage page I wrote List EOIs by job reference. My extra features show how many people have applied for each job, keep the search word in the box with a results count, and fill in the job reference automatically when you click Apply.', 'ذو العقل يشقى في النعيم بعقله وأخو الجهالة في الشقاوة ينعم', 'The intelligent suffer even amid comfort because of their minds, while the ignorant enjoy themselves even in hardship.', 'Biochemist', 'Coffee', 'Al Khor, Qatar and Algiers, Algeria'),
('Zayan', '106683009', 'Application page and EOI processing', 'Created the application page layout, form fields and labels, added HTML validation and the POST submission destination, and used inline blocks. Led the form checks.', 'I designed the eoi table with a status field (New, Current, Final). I converted the form to apply.php, turned off browser validation, and wrote process_eoi.php, which blocks direct access, cleans and checks every field on the server, creates the eoi table if needed, saves the application and shows the new EOI number. My extra feature is track.php, where applicants enter their EOI number and email to see their application status as a progress tracker.', 'سیکھنا، کچھ نیا تخلیق کرنا، اور اپنے ہر منصوبے کے ذریعے بہتری لانا۔', 'Learning, creating, and improving through every project I build.', 'Software Engineer', 'Coffee', 'Mumbai'),
('Asad Omar', '106680819', 'About page and EOI status', 'Developed and styled the About page using HTML and CSS, including team profiles, member contributions, photographs and the fun facts table. Coordinated the team''s work, helped members resolve coding and styling issues, and set up GitHub branches.', 'I created the about table and converted the About page to about.php so our member cards and contributions load from the database. On the manage page I wrote Change EOI status, which checks the EOI exists and then uses UPDATE. My extra features are dashboard cards that count applications by status with GROUP BY, and coloured status badges in the results table.', 'بیشک مشکل کے ساتھ آسانی ہے', 'Indeed, with hardship comes ease. Quran, Surah Ash-Sharh (94:6).', 'Tech Entrepreneur', 'Red Bull', 'Delhi, India'),
('Joud Khalal', '106198066', 'Our Impact page, fun facts and deleting EOIs', 'I worked on the Our Impact page for the Bayloom website. I created the page using HTML and CSS and worked on its design, layout, text, and background image. I also created and managed the Jira Scrum board to organise tasks and help the team track the project''s progress.', 'I converted the Our Impact page to impact.php using the shared include files and made the fun facts table on the About page load from the database. On the manage page I wrote Delete EOIs by job reference, which counts the EOIs and then uses DELETE. My extra features are a bar chart of applications per job and a confirm step before anything is deleted.', 'مَا أَصَابَكَ لَمْ يَكُنْ لِيُخْطِئَكَ، وَمَا أَخْطَأَكَ لَمْ يَكُنْ لِيُصِيبَكَ', 'What has befallen you could not have missed you, and what has missed you could not have befallen you.', 'Red Team Operator', 'French fries', 'Damascus, Syria');
