-- Create database
CREATE DATABASE IF NOT EXISTS `user_profiles`
  CHARACTER SET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;
USE `user_profiles`;

-- Users table (login / role info)
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('user','staff','admin') NOT NULL DEFAULT 'user',
  `status` ENUM('active','inactive','blocked') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Profiles table (personal details, one-per-user typical)
CREATE TABLE `profiles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `first_name` VARCHAR(100),
  `last_name` VARCHAR(100),
  `phone` VARCHAR(30),
  `address` TEXT,
  `dob` DATE NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_profiles_user` (`user_id`),
  CONSTRAINT `fk_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Payments table
CREATE TABLE `payments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` INT UNSIGNED NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `method` ENUM('card','cash','online','other') NOT NULL DEFAULT 'online',
  `status` ENUM('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `transaction_id` VARCHAR(255) NULL,
  `paid_at` DATETIME NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_payments_booking` (`booking_id`),
  KEY `idx_payments_user` (`user_id`),
  CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Bookings table
CREATE TABLE `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `profile_id` INT UNSIGNED NULL,
  `room_no` VARCHAR(50) NULL,
  `check_in` DATETIME NOT NULL,
  `check_out` DATETIME NOT NULL,
  `num_guests` SMALLINT UNSIGNED DEFAULT 1,
  `status` ENUM('booked','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'booked',
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `payment_id` INT UNSIGNED NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_bookings_user` (`user_id`),
  KEY `idx_bookings_profile` (`profile_id`),
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_bookings_profile` FOREIGN KEY (`profile_id`) REFERENCES `profiles`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Cancelled bookings
CREATE TABLE `cancelbookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NULL,
  `reason` TEXT NULL,
  `cancelled_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `refund_amount` DECIMAL(10,2) NULL,
  `processed_by` INT UNSIGNED NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cancel_booking` (`booking_id`),
  CONSTRAINT `fk_cancel_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Emergency keys (issued to guest/staff for rooms)
CREATE TABLE `emergency_keys` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_ref` VARCHAR(100) NOT NULL,
  `booking_id` INT UNSIGNED NULL,
  `issued_to_user_id` INT UNSIGNED NULL,
  `email` VARCHAR(255) NULL,
  `key_code` VARCHAR(10) NOT NULL,
  `issued_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` DATETIME NOT NULL,
  `used_at` DATETIME NULL,
  `is_used` TINYINT(1) NOT NULL DEFAULT 0,
  `notes` TEXT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ek_booking` (`booking_id`),
  CONSTRAINT `fk_ek_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Maintenance access log (for staff)
CREATE TABLE `maintenance_access` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `staff_user_id` INT UNSIGNED NOT NULL,
  `room_no` VARCHAR(50) NOT NULL,
  `access_granted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `access_revoked_at` DATETIME NULL,
  `purpose` TEXT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_maintenance_staff` (`staff_user_id`),
  CONSTRAINT `fk_maintenance_staff` FOREIGN KEY (`staff_user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Feedback table
CREATE TABLE `feedback` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `booking_id` INT UNSIGNED NULL,
  `rating` TINYINT UNSIGNED CHECK (rating BETWEEN 1 AND 5),
  `comments` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_feedback_user` (`user_id`),
  CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;