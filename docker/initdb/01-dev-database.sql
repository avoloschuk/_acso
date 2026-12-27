-- Second database on the same MariaDB server: the new dev WordPress (acso-local wp-dev).
-- Runs once on first init of an empty db volume. For an existing volume, the start script applies it.
CREATE DATABASE IF NOT EXISTS `acso_dev` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON `acso_dev`.* TO 'acso'@'%';
FLUSH PRIVILEGES;
