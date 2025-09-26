RENAME TABLE `solvonix_crm`.`contact_fields` TO `solvonix_crm`.`custom_fields`;
ALTER TABLE `solvonix_crm`.`custom_fields` ADD COLUMN `field_for` ENUM('Contacts','Leads') NULL AFTER `id`; 
UPDATE `solvonix_crm`.`custom_fields` SET `field_for` = 'Contacts';