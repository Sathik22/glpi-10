<?php
/**
 * Install script for Guacamole plugin
 */

function plugin_guacamole_install() {
   global $DB;

   if (!$DB->tableExists("glpi_plugin_guacamole_configs")) {
      $DB->runFile(GLPI_ROOT . "/plugins/guacamole/install/sql/empty-1.0.0.sql");
   } else {
      // Ensure auth_backend column exists
      if (!$DB->fieldExists("glpi_plugin_guacamole_configs", "auth_backend")) {
         $DB->query("ALTER TABLE glpi_plugin_guacamole_configs ADD COLUMN auth_backend VARCHAR(50) DEFAULT 'mysql'");
      }
   }

   return true;
}

function plugin_guacamole_uninstall() {
   global $DB;

   if ($DB->tableExists("glpi_plugin_guacamole_configs")) {
      $DB->query("DROP TABLE glpi_plugin_guacamole_configs");
   }

   return true;
}

