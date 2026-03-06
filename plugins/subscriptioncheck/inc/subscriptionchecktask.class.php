<?php

class PluginSubscriptioncheckTask extends CommonDBTM {

    static function cron($task) {
        global $DB;

        // Custom field IDs (Update with actual IDs)
        $endDateFieldID = 4;   // e.g., 'subscription_end_date'
        $statusFieldID  = 5;   // e.g., 'subscription_status'

        // Dropdown values (these are dropdown item IDs, NOT text)
        $statusExpiredID = 2; // "Expired"
        $statusActiveID  = 1; // "Active"

        $today = date('Y-m-d');

        $res = $DB->request([
            'SELECT' => ['items_id', 'value'],
            'FROM'   => 'glpi_plugin_fields_userfieldvalues',
            'WHERE'  => ['plugin_fields_fields_id' => $endDateFieldID]
        ]);

        foreach ($res as $row) {
            $userid = $row['items_id'];
            $end_date = $row['value'];

            if (!strtotime($end_date)) continue;

            $new_status = (strtotime($end_date) < strtotime($today)) ? $statusExpiredID : $statusActiveID;

            $existing = $DB->request([
                'SELECT' => 'id',
                'FROM'   => 'glpi_plugin_fields_userfieldvalues',
                'WHERE'  => [
                    'plugin_fields_fields_id' => $statusFieldID,
                    'items_id'                => $userid
                ]
            ])->next();

            if ($existing) {
                $DB->update('glpi_plugin_fields_userfieldvalues', [
                    'value' => $new_status
                ], [
                    'plugin_fields_fields_id' => $statusFieldID,
                    'items_id'                => $userid
                ]);
            } else {
                $DB->insert('glpi_plugin_fields_userfieldvalues', [
                    'plugin_fields_fields_id' => $statusFieldID,
                    'items_id'                => $userid,
                    'value'                   => $new_status
                ]);
            }
        }

        $task->setVolume($res->numrows());  // Log how many were processed
        return true;
    }
}

