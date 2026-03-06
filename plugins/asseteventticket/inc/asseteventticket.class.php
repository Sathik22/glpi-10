<?php
if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access directly.");
}

class PluginAssetEventTicket extends CommonDBTM {

    static $rightname = 'plugin_asseteventticket';

    public static function runMonitor() {
        $python_path = GLPI_ROOT . "/plugins/asseteventticket/bin/monitor.py";
        exec("nohup python3 $python_path > /tmp/asset_event_monitor.log 2>&1 &");
    }
}

