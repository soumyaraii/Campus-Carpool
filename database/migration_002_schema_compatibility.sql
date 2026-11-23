-- Safe, repeatable compatibility migration for existing CampusCarpool databases.
-- Run this in phpMyAdmin with the campuscarpool database selected.
USE campuscarpool;

SET @has_gender = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'gender'
);
SET @sql_gender = IF(
  @has_gender = 0,
  "ALTER TABLE users ADD COLUMN gender ENUM('male','female','other') NULL AFTER year",
  'SELECT "users.gender already exists"'
);
PREPARE stmt_gender FROM @sql_gender;
EXECUTE stmt_gender;
DEALLOCATE PREPARE stmt_gender;

SET @has_preferences = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'rides' AND COLUMN_NAME = 'preferences'
);
SET @sql_preferences = IF(
  @has_preferences = 0,
  'ALTER TABLE rides ADD COLUMN preferences TEXT NULL AFTER description',
  'SELECT "rides.preferences already exists"'
);
PREPARE stmt_preferences FROM @sql_preferences;
EXECUTE stmt_preferences;
DEALLOCATE PREPARE stmt_preferences;
