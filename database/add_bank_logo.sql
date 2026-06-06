-- Add logo column to bank_settings table
ALTER TABLE bank_settings ADD COLUMN logo VARCHAR(255) DEFAULT NULL AFTER bank_name;
