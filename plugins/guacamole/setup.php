<?php
define('PLUGIN_GUACAMOLE_VERSION', '1.0.0');

function plugin_version_guacamole()
{
    return [
        'name' => 'Guacamole Integration',
        'version' => PLUGIN_GUACAMOLE_VERSION,
        'author' => 'Altnix',
        'license' => 'GPLv2+',
        'homepage' => '',
        'minGlpiVersion' => '10.0',
        'icon' => GLPI_PLUGIN_DOC_DIR . "/guacamole/pics/emoticon-48-48.png"
    ];
}

function plugin_guacamole_check_prerequisites()
{
    if (version_compare(GLPI_VERSION, '10.0', '<')) {
        echo "This plugin requires GLPI >= 10.0";
        return false;
    }
    return true;
}

function plugin_guacamole_check_config()
{
    global $DB;
    $table = 'glpi_plugin_guacamole_configs';
    if (!$DB->tableExists($table)) {
        Session::addMessageAfterRedirect(__('Guacamole configuration table missing'), false, ERROR);
        return false;
    }
    $config = $DB->request(['FROM' => $table, 'LIMIT' => 1])->current();
    if (empty($config['guacamole_url']) || empty($config['username'])) {
        Session::addMessageAfterRedirect(__('Guacamole server URL or username missing'), false, ERROR);
        return false;
    }
    return true;
}

function plugin_guacamole_install()
{
    global $DB;
    $table = 'glpi_plugin_guacamole_configs';
    if (!$DB->tableExists($table)) {
        $query = "CREATE TABLE `$table` (
            `id` INT NOT NULL AUTO_INCREMENT,
            `guacamole_url` VARCHAR(255) NOT NULL,
            `username` VARCHAR(255) NOT NULL,
            `password` VARCHAR(255) NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $DB->queryOrDie($query, "Error creating $table table");
    }
    return true;
}

function plugin_guacamole_uninstall()
{
    global $DB;
    $table = 'glpi_plugin_guacamole_configs';
    if ($DB->tableExists($table)) {
        $query = "DROP TABLE `$table`";
        $DB->queryOrDie($query, "Error dropping $table table");
    }
    return true;
}

function plugin_init_guacamole()
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['guacamole'] = true;
    $PLUGIN_HOOKS['config_page']['guacamole'] = 'front/config.form.php';

    // Register PluginGuacamoleGuacamole class and add tab on Computers & Tickets
    Plugin::registerClass('PluginGuacamoleGuacamole', ['addtabon' => ['Computer', 'Ticket']]);

    // If you'd like an item update hook to add a quick button somewhere:
    $PLUGIN_HOOKS['item_update']['guacamole'] = ['Ticket', 'PluginGuacamoleGuacamole::addRemoteButton'];
}
?>