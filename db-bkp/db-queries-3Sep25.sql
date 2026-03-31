ALTER TABLE `users` ENGINE=INNODB; 
CREATE TABLE `contact_activity_logs`( `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `field_name` VARCHAR(255), `old_value` VARCHAR(255), `new_value` VARCHAR(255), `user_id` BIGINT UNSIGNED, `created_at` DATETIME, `updated_at` DATETIME, PRIMARY KEY (`id`) ) ENGINE=INNODB CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; 
ALTER TABLE `contact_activity_logs` ADD COLUMN `contact_id` BIGINT UNSIGNED NULL AFTER `id`;
ALTER TABLE `contact_activity_logs` ADD FOREIGN KEY (`contact_id`) REFERENCES `contacts`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE, ADD FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON UPDATE NO ACTION ON DELETE NO ACTION; 






