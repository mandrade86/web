-- =============================================================================
-- INMOTION HOSTING — actualizar base de datos existente (modo construcción)
-- Ejecutar en phpMyAdmin: selecciona tu base → pestaña SQL → pegar → Continuar
-- =============================================================================
-- Si al ejecutar ves error "Duplicate column name", los campos ya existen: ignora.
-- Instalación nueva desde cero: usa database/schema.sql + database/seed.sql (ya incluye estos campos).
-- =============================================================================

SET NAMES utf8mb4;

ALTER TABLE `site_settings`
  ADD COLUMN `maintenance_mode` TINYINT(1) NOT NULL DEFAULT 0 AFTER `contact_hours`,
  ADD COLUMN `maintenance_message` TEXT NULL AFTER `maintenance_mode`;

-- Activar construcción manualmente (opcional):
-- UPDATE `site_settings` SET `maintenance_mode` = 1, `maintenance_message` = '<p>Volvemos pronto.</p>' WHERE `id` = 1;

-- Desactivar:
-- UPDATE `site_settings` SET `maintenance_mode` = 0 WHERE `id` = 1;
