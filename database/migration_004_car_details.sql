-- Adds the driver's car name and car number to rides. Run once (phpMyAdmin -> campuscarpool -> SQL).
-- If you get "Duplicate column name", the columns already exist and you are done.
USE campuscarpool;
ALTER TABLE rides
  ADD COLUMN car_name   VARCHAR(60) NULL AFTER women_only,
  ADD COLUMN car_number VARCHAR(20) NULL AFTER car_name;
