<?php
if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access directly.");
}

Html::header('Asset Event Ticket', $_SERVER['PHP_SELF'], "plugins");

if (isset($_POST['run_monitor'])) {
    PluginAssetEventTicket::runMonitor();
    echo "<div class='successbox'>Monitor script started. Check /tmp/asset_event_monitor.log for output.</div>";
}
?>
<form method="post">
    <input type="submit" name="run_monitor" value="Start Monitor Script" class="submit">
</form>
<?php
Html::footer();

