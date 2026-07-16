-- ============================================================
-- phpMyAdmin SQL Dump — Complete Final Normalized Schema
-- Database   : company
-- Company    : Roriri Software Solutions
-- Generated  : Jun 04, 2026
--
-- TABLES:
--   1. admins
--   2. company_settings      (1-to-1 → admins)
--   3. departments
--   4. roles
--   5. categories
--   6. persons               (basic info)
--   7. person_details        (1-to-1 → persons)
--   8. person_departments    (many-to-many → persons + departments)
--   9. person_roles          (many-to-many → persons + roles)
--  10. certificates          (→ persons, categories)
--  11. letters               (→ persons, categories)
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `company`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `company`;


-- ============================================================
-- 1. admins
-- ============================================================
CREATE TABLE `admins` (
  `id`         int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`   varchar(100)     NOT NULL,
  `password`   varchar(255)     NOT NULL,
  `created_at` timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Admin login credentials only';

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', 'hashed_password_here');


-- ============================================================
-- 2. company_settings  (1-to-1 with admins)
-- ============================================================
CREATE TABLE `company_settings` (
  `id`                    int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id`              int(10) UNSIGNED NOT NULL,
  `company_name`          varchar(200)     NOT NULL DEFAULT 'Roriri Software Solutions',
  `company_tagline`       varchar(255)     DEFAULT 'Excellence in Every Step',
  `company_address`       text             DEFAULT NULL,
  `company_phone`         varchar(20)      DEFAULT NULL,
  `company_email`         varchar(180)     DEFAULT NULL,
  `company_website`       varchar(255)     DEFAULT NULL,
  `company_logo`          varchar(500)     DEFAULT NULL,
  `letterhead_image`      varchar(500)     DEFAULT NULL,
  `cert_bg_intern`        varchar(500)     DEFAULT NULL,
  `cert_bg_employee`      varchar(500)     DEFAULT NULL,
  `cert_bg_iv`            varchar(500)     DEFAULT NULL,
  `certificate_bg_course` varchar(500)     DEFAULT NULL,
  `updated_at`            timestamp        NOT NULL DEFAULT current_timestamp()
                                           ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cs_admin` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Company branding and contact info — 1-to-1 with admins';

INSERT INTO `company_settings` (`admin_id`, `company_name`, `company_tagline`) VALUES
(1, 'Roriri Software Solutions', 'Excellence in Every Step');


-- ============================================================
-- 3. departments
-- ============================================================
CREATE TABLE `departments` (
  `id`              int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `department_name` varchar(150)     NOT NULL,
  `department_code` varchar(20)      NOT NULL,
  `description`     text             DEFAULT NULL,
  `created_at`      timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dept_name` (`department_name`),
  UNIQUE KEY `uq_dept_code` (`department_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Department master list';

INSERT INTO `departments` (`department_name`, `department_code`, `description`) VALUES
('Computer Science',       'CS',    'CS and software related programs'),
('Information Technology', 'IT',    'IT infrastructure and systems'),
('Electronics',            'ECE',   'Electronics and communication'),
('Mechanical',             'MECH',  'Mechanical engineering'),
('Civil',                  'CIVIL', 'Civil engineering'),
('Human Resources',        'HR',    'HR, recruitment and employee relations'),
('Finance',                'FIN',   'Accounts, budgeting and financial planning'),
('Marketing',              'MKT',   'Brand, campaigns and outreach');


-- ============================================================
-- 4. roles
-- ============================================================
CREATE TABLE `roles` (
  `id`          int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_name`   varchar(100)     NOT NULL,
  `description` text             DEFAULT NULL,
  `created_at`  timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Roles: Intern, Employee, Industrial Visit, Course, etc.';

INSERT INTO `roles` (`role_name`, `description`) VALUES
('Intern',           'Internship program participant'),
('Employee',         'Full-time or part-time employee'),
('Industrial Visit', 'Industrial visit participant'),
('Course',           'Training or course participant');


-- ============================================================
-- 5. categories
-- ============================================================
CREATE TABLE `categories` (
  `id`            int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` varchar(150)     NOT NULL,
  `category_type` varchar(100)     DEFAULT NULL,
  `slug`          varchar(200)     NOT NULL,
  `created_at`    timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cat_name` (`category_name`),
  UNIQUE KEY `uq_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Categories for certificates and letters';


-- ============================================================
-- 6. persons  (basic info only)
-- ============================================================
CREATE TABLE `persons` (
  `id`          int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name`   varchar(200)     NOT NULL,
  `institution` varchar(200)     DEFAULT NULL,
  `status`      enum('active','inactive','suspended')
                                 NOT NULL DEFAULT 'active',
  `created_at`  timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_persons_name`   (`full_name`),
  KEY `idx_persons_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='All recipients — basic info (interns, employees, visitors, course members)';

INSERT INTO `persons` (`id`, `full_name`, `institution`, `status`) VALUES
(1, 'Arjun Kumar',  'SRM Institute',     'active'),
(2, 'Priya Sharma', 'Anna University',   'active'),
(3, 'Ravi Menon',   'Roriri Software',   'active');


-- ============================================================
-- 7. person_details  (1-to-1 with persons — contact & personal)
-- ============================================================
CREATE TABLE `person_details` (
  `id`        int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id` int(10) UNSIGNED NOT NULL,
  `email`     varchar(180)     DEFAULT NULL,
  `phone`     varchar(20)      DEFAULT NULL,
  `dob`       date             DEFAULT NULL,
  `gender`    enum('male','female','other','prefer_not_to_say') DEFAULT NULL,
  `address`   text             DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pd_person` (`person_id`),
  UNIQUE KEY `uq_pd_email`  (`email`),
  KEY `idx_pd_gender` (`gender`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Detailed personal info — 1-to-1 with persons';

INSERT INTO `person_details` (`person_id`, `email`, `phone`, `dob`, `gender`, `address`) VALUES
(1, 'arjun.kumar@roriri.com',  '+91 98001 11111', '2000-04-15', 'male',   'Chennai, Tamil Nadu'),
(2, 'priya.sharma@roriri.com', '+91 98002 22222', '2001-08-22', 'female', 'Coimbatore, Tamil Nadu'),
(3, 'ravi.menon@roriri.com',   '+91 98003 33333', '1995-01-10', 'male',   'Tirunelveli, Tamil Nadu');


-- ============================================================
-- 8. person_departments  (many-to-many: persons ↔ departments)
-- ============================================================
CREATE TABLE `person_departments` (
  `id`            int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id`     int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `joining_date`  date             NOT NULL,
  `status`        enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at`    timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_person_dept` (`person_id`, `department_id`),
  KEY `idx_pd_person`     (`person_id`),
  KEY `idx_pd_department` (`department_id`),
  KEY `idx_pd_status`     (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Maps persons to departments (many-to-many junction)';

INSERT INTO `person_departments` (`person_id`, `department_id`, `joining_date`, `status`) VALUES
(1, 1, '2024-01-15', 'active'),
(2, 2, '2024-03-01', 'active'),
(3, 6, '2023-07-10', 'active');


-- ============================================================
-- 9. person_roles  (many-to-many: persons ↔ roles)
-- ============================================================
CREATE TABLE `person_roles` (
  `id`            int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id`     int(10) UNSIGNED NOT NULL,
  `role_id`       int(10) UNSIGNED NOT NULL,
  `assigned_date` date             NOT NULL,
  `status`        enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at`    timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_person_role` (`person_id`, `role_id`),
  KEY `idx_pr_person` (`person_id`),
  KEY `idx_pr_role`   (`role_id`),
  KEY `idx_pr_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Maps persons to roles (many-to-many junction)';

INSERT INTO `person_roles` (`person_id`, `role_id`, `assigned_date`, `status`) VALUES
(1, 1, '2024-01-15', 'active'),
(2, 1, '2024-03-01', 'active'),
(3, 2, '2023-07-10', 'active');


-- ============================================================
-- 10. certificates  (→ persons, categories)
-- ============================================================
CREATE TABLE `certificates` (
  `id`          int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id`   int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `cert_type`   varchar(100)     NOT NULL,
  `start_date`  date             DEFAULT NULL,
  `end_date`    date             DEFAULT NULL,
  `issue_date`  date             DEFAULT NULL,
  `duration`    varchar(100)     DEFAULT NULL,
  `performance` varchar(100)     DEFAULT NULL,
  `extra_notes` text             DEFAULT NULL,
  `created_at`  timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_cert_person`   (`person_id`),
  KEY `idx_cert_category` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Certificates issued — person info via persons FK';


-- ============================================================
-- 11. letters  (→ persons, categories)
-- ============================================================
CREATE TABLE `letters` (
  `id`          int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `person_id`   int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `letter_type` varchar(100)     NOT NULL,
  `issue_date`  date             DEFAULT NULL,
  `start_date`  date             DEFAULT NULL,
  `end_date`    date             DEFAULT NULL,
  `salary`      decimal(10,2)    DEFAULT NULL,
  `ctc`         decimal(10,2)    DEFAULT NULL,
  `duration`    varchar(100)     DEFAULT NULL,
  `signatory`   varchar(200)     DEFAULT NULL,
  `employee_id` varchar(100)     DEFAULT NULL,
  `extra_notes` text             DEFAULT NULL,
  `created_at`  timestamp        NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_letter_person`   (`person_id`),
  KEY `idx_letter_category` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Letters issued — person info via persons FK';


-- ============================================================
-- FOREIGN KEY CONSTRAINTS
-- ============================================================

-- 2. company_settings → admins
ALTER TABLE `company_settings`
  ADD CONSTRAINT `fk_cs_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- 7. person_details → persons (1-to-1)
ALTER TABLE `person_details`
  ADD CONSTRAINT `fk_pdet_person`
    FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- 8. person_departments → persons
ALTER TABLE `person_departments`
  ADD CONSTRAINT `fk_pd_person`
    FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- 8. person_departments → departments
ALTER TABLE `person_departments`
  ADD CONSTRAINT `fk_pd_department`
    FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- 9. person_roles → persons
ALTER TABLE `person_roles`
  ADD CONSTRAINT `fk_pr_person`
    FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- 9. person_roles → roles
ALTER TABLE `person_roles`
  ADD CONSTRAINT `fk_pr_role`
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- 10. certificates → persons
ALTER TABLE `certificates`
  ADD CONSTRAINT `fk_cert_person`
    FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- 10. certificates → categories
ALTER TABLE `certificates`
  ADD CONSTRAINT `fk_cert_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE;

-- 11. letters → persons
ALTER TABLE `letters`
  ADD CONSTRAINT `fk_letter_person`
    FOREIGN KEY (`person_id`) REFERENCES `persons` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE;

-- 11. letters → categories
ALTER TABLE `letters`
  ADD CONSTRAINT `fk_letter_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
