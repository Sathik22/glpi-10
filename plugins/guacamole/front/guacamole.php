<?php
include('../../../inc/includes.php');

Session::checkLoginUser();

// Accept POST/GET id parameter and type
$id = $_REQUEST['id'] ?? 0;
$type = $_REQUEST['type'] ?? 'Computer';

// Build the GLPI object
if ($type === 'Ticket') {
    $item = new Ticket();
} else {
    $item = new Computer();
}

if ($item->getFromDB($id)) {
    PluginGuacamoleGuacamole::displayTabContentForItem($item);
} else {
    echo "<div>" . __('Item not found') . "</div>";
}

Html::footer();
?>

