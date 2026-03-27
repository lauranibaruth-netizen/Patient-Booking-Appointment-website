-- Fix for remember_token column missing in patients table
-- Run this in phpMyAdmin or MySQL CLI if needed

USE hospital_systems;

ALTER TABLE patients ADD COLUMN IF NOT EXISTS remember_token VARCHAR(255) DEFAULT NULL;

-- Verify
DESCRIBE patients;

