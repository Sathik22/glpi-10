CREATE TABLE `glpi_plugin_guacamole_configs` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `guacamole_url` VARCHAR(255) NOT NULL,
  `username` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `auth_backend` VARCHAR(50) NOT NULL DEFAULT 'mysql',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

