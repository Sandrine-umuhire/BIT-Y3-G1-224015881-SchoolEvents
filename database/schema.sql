-- Online School Event Management System
-- UMUHIRE SANDRINE - 224015881
-- 3NF schema: users, schools, events, rsvps

CREATE DATABASE IF NOT EXISTS school_events
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school_events;

DROP TABLE IF EXISTS rsvps;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS schools;

CREATE TABLE schools (
  school_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL UNIQUE,
  location      VARCHAR(120) NOT NULL,
  contact_email VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE users (
  user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','school','student') NOT NULL DEFAULT 'student',
  school_id     INT UNSIGNED NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_school FOREIGN KEY (school_id)
    REFERENCES schools(school_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE events (
  event_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  school_id   INT UNSIGNED NOT NULL,
  title       VARCHAR(150) NOT NULL,
  event_date  DATETIME     NOT NULL,
  venue       VARCHAR(120) NOT NULL,
  description TEXT         NOT NULL,
  CONSTRAINT fk_events_school FOREIGN KEY (school_id)
    REFERENCES schools(school_id) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX idx_events_date (event_date)
) ENGINE=InnoDB;

CREATE TABLE rsvps (
  rsvp_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id     INT UNSIGNED NOT NULL,
  user_id      INT UNSIGNED NOT NULL,
  status       ENUM('going','maybe','not_going') NOT NULL DEFAULT 'going',
  responded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_rsvps_event FOREIGN KEY (event_id)
    REFERENCES events(event_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_rsvps_user FOREIGN KEY (user_id)
    REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT uq_rsvp UNIQUE (event_id, user_id)
) ENGINE=InnoDB;
