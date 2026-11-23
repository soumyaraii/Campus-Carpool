-- Safe, repeatable migration: adds rides.women_only (female-passengers-only rides).
-- Run once in phpMyAdmin with the campuscarpool database selected.
USE campuscarpool;

SET @has_col = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'rides' AND COLUMN_NAME = 'women_only'
);
SET @sql_col = IF(
  @has_col = 0,
  'ALTER TABLE rides ADD COLUMN women_only TINYINT(1) NOT NULL DEFAULT 0 AFTER preferences',
  'SELECT "rides.women_only already exists"'
);
PREPARE stmt_col FROM @sql_col;
EXECUTE stmt_col;
DEALLOCATE PREPARE stmt_col;
