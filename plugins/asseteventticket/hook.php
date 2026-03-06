<?php
if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access directly.");
}

function plugin_asseteventticket_add_menu() {
    global $MENU;

    $MENU['tools']['Asset Event Ticket'] = [
        'page'   => '/plugins/asseteventticket/front/config.form.php',
        'access' => 'plugin_asseteventticket'
    ];
}
