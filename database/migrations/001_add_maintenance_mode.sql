-- Migración: modo "sitio en construcción"
-- Ejecutar UNA VEZ en phpMyAdmin (InMotion / cPanel) si la base ya existía sin estos campos.
-- Si acabas de importar schema.sql completo desde cero, no necesitas este archivo.

SET NAMES utf8mb4;

ALTER TABLE `site_settings`
  ADD COLUMN `maintenance_mode` TINYINT(1) NOT NULL DEFAULT 0 AFTER `contact_hours`,
  ADD COLUMN `maintenance_message` TEXT NULL AFTER `maintenance_mode`;

-- Opcional: activar construcción desde SQL (el público verá la página 503; /admin sigue accesible)
-- UPDATE `site_settings` SET `maintenance_mode` = 1 WHERE `id` = 1;
