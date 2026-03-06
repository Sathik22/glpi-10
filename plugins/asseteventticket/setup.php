<?php
// Plugin initialization
function plugin_init_asseteventticket() {
    global $PLUGIN_HOOKS;

    // CSRF compliance
    $PLUGIN_HOOKS['csrf_compliant']['asseteventticket'] = true;

    // Plugin configuration page
    $PLUGIN_HOOKS['config_page']['asseteventticket'] = 'front/config.form.php';

    // Add plugin to Tools menu
    $PLUGIN_HOOKS['menu_toadd']['asseteventticket'] = [
        'title'  => 'Asset Event Ticket',
        'page'   => 'front/config.form.php',
        'access' => 'plugin_asseteventticket'
    ];
}

// Plugin version information
function plugin_version_asseteventticket() {
    return [
        'name'           => "Asset Event Ticket",
        'version'        => '1.0.0',
        'author'         => 'Altnix',
        'license'        => 'GPLv2+',
        'homepage'       => '',
        'minGlpiVersion' => '10.0'
    ];
}

// Check prerequisites before install
function plugin_asseteventticket_check_prerequisites() {
    if (version_compare(GLPI_VERSION, '10.0', '<')) {
        echo "Plugin requires GLPI 10.0 or higher";
        return false;
    }
    return true;
}

// Check plugin configuration
function plugin_asseteventticket_check_config() {
    return true;
}

// Install function
function plugin_asseteventticket_install() {
    return true;  // No database changes required
}

// Uninstall function
function plugin_asseteventticket_uninstall() {
    return true;  // No cleanup required
}

