-- Online Women's Fitness Program System
-- Compatible with common XAMPP MySQL/MariaDB versions.
-- Import this file first in phpMyAdmin.

CREATE DATABASE IF NOT EXISTS online_womens_fitness
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE online_womens_fitness;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'trainer', 'member') NOT NULL DEFAULT 'member',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE users
  MODIFY role ENUM('admin', 'trainer', 'member') NOT NULL DEFAULT 'member';

CREATE TABLE IF NOT EXISTS programs (
    program_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    trainer_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    duration_weeks SMALLINT UNSIGNED NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (program_id),
    KEY idx_programs_trainer (trainer_id),
    CONSTRAINT fk_program_trainer
      FOREIGN KEY (trainer_id) REFERENCES users(user_id)
      ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS enrolments (
    enrolment_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    program_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    enrolled_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    progress_pct DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (enrolment_id),
    UNIQUE KEY uq_program_member (program_id, user_id),
    KEY idx_enrolments_user (user_id),
    CONSTRAINT fk_enrol_program
      FOREIGN KEY (program_id) REFERENCES programs(program_id)
      ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enrol_user
      FOREIGN KEY (user_id) REFERENCES users(user_id)
      ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A workout belongs to one member's enrolment so that one member's
-- completion status does not change another member's progress.
CREATE TABLE IF NOT EXISTS workouts (
    workout_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    enrolment_id INT UNSIGNED NOT NULL,
    week_no SMALLINT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    completed TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (workout_id),
    KEY idx_workouts_enrolment (enrolment_id),
    CONSTRAINT fk_workout_enrolment
      FOREIGN KEY (enrolment_id) REFERENCES enrolments(enrolment_id)
      ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
