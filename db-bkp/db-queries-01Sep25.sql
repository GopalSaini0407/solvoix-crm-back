CREATE TABLE `solvonix_crm`.`contacts` ( PRIMARY KEY(`id`),KEY `lead_stage`( `lead_stage` ))ENGINE=INNODB COLLATE = utf8mb4_unicode_ci COMMENT = '' SELECT `id`, `first_name`, `middle_name`, `last_name`, `salutation`, `country_code`, `mobile`, `email`, `lead_source`, `lead_stage`, `currency`, `lead_value`, `created_at`, `updated_at` FROM `solvonix_crm`.`leads` WHERE 1 = 0; 

ALTER TABLE `solvonix_crm`.`contacts` DROP COLUMN `lead_source`, DROP COLUMN `lead_stage`, DROP COLUMN `currency`, DROP COLUMN `lead_value`, CHANGE `salutation` `salutation` ENUM('Mr.','Mrs.','Miss','Master','Ms','Dr.','Shri','Smt.') CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci NULL AFTER `id`, DROP INDEX `lead_stage`; 

ALTER TABLE `solvonix_crm`.`leads` DROP COLUMN `first_name`, DROP COLUMN `middle_name`, DROP COLUMN `last_name`, DROP COLUMN `salutation`, DROP COLUMN `country_code`, DROP COLUMN `mobile`, DROP COLUMN `email`, ADD COLUMN `contact_id` BIGINT UNSIGNED NULL AFTER `id`, ADD FOREIGN KEY (`contact_id`) REFERENCES `solvonix_crm`.`contacts`(`id`) ON DELETE CASCADE; 

CREATE TABLE `solvonix_crm`.`contact_fields`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `field_name` VARCHAR(255), `field_type` ENUM('Integer','String','Large Text','Options','Date','Date & Time','List'), `display_text` VARCHAR(255), `field_options` TEXT, `is_required` TINYINT(1) DEFAULT 0, `placeholder` VARCHAR(500), `table_name` VARCHAR(255), `table_column` VARCHAR(255), `field_group` VARCHAR(255), `priority` INT(5), `created_at` DATETIME, `updated_at` DATETIME, PRIMARY KEY (`id`) ) ENGINE=INNODB CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; 

ALTER TABLE `solvonix_crm`.`contact_fields` CHANGE `field_type` `field_type` ENUM('Integer','String','LargeText','Options','Date','DateTime','List') CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci NULL, ADD COLUMN `is_multiple` TINYINT(1) DEFAULT 0 NULL AFTER `field_options`; 

ALTER TABLE `solvonix_crm`.`contact_fields` CHANGE `field_type` `field_type` ENUM('Integer','String','LargeText','Options','Date','DateTime','List','File') CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci NULL; 

ALTER TABLE `solvonix_crm`.`contact_fields` ADD COLUMN `is_email` TINYINT(1) DEFAULT 0 NULL AFTER `is_required`, ADD COLUMN `allowed_extensions` VARCHAR(255) NULL AFTER `priority`, ADD COLUMN `file_size` INT(10) NULL AFTER `allowed_extensions`, ADD COLUMN `dimensions` TINYINT(1) DEFAULT 0 NULL AFTER `file_size`, ADD COLUMN `file_width` INT(5) NULL AFTER `dimensions`, ADD COLUMN `file_height` INT(5) NULL AFTER `file_width`, ADD COLUMN `validation_rule` TEXT NULL AFTER `file_height`; 


