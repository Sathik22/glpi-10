<?php
// Include GLPI core includes
include('../../../inc/includes.php');

// Check if the user has permission to update configurations
if (!Session::haveRight('config', UPDATE)) {
    Html::displayRightError();
}

// Handle form submission
if (isset($_POST['update'])) {
    global $DB;

    // Sanitize and validate input
    $guacamole_url = $DB->escape($_POST['guacamole_url'] ?? '');
    $username = $DB->escape($_POST['username'] ?? '');
    $password = $DB->escape($_POST['password'] ?? '');

    // Validate URL (basic check)
    if (!filter_var($guacamole_url, FILTER_VALIDATE_URL)) {
        Session::addMessageAfterRedirect(__('Invalid Guacamole Server URL'), false, ERROR);
    } else {
        // Update or insert config into glpi_plugin_guacamole_configs table
        $config_table = 'glpi_plugin_guacamole_configs';
        if ($DB->numrows($DB->request(['FROM' => $config_table])) > 0) {
            $DB->update(
                $config_table,
                [
                    'guacamole_url' => $guacamole_url,
                    'username'      => $username,
                    'password'      => $password
                ],
                ['id' => 1]
            );
            Session::addMessageAfterRedirect(__('Configuration updated successfully'), false, INFO);
        } else {
            $DB->insert(
                $config_table,
                [
                    'guacamole_url' => $guacamole_url,
                    'username'      => $username,
                    'password'      => $password
                ]
            );
            Session::addMessageAfterRedirect(__('Configuration created successfully'), false, INFO);
        }
    }

    Html::back();
}

// Load current configuration (if any)
global $DB;
$config_table = 'glpi_plugin_guacamole_configs';
$config = $DB->request(['FROM' => $config_table, 'LIMIT' => 1])->current() ?: [
    'guacamole_url' => 'http://172.16.195.3:8080',
    'username'      => 'guacadmin',
    'password'      => 'guacadmin'
];

// Display the configuration form
Html::header(__('Guacamole Integration Configuration'), $_SERVER['PHP_SELF'], 'config', 'plugins');

echo "<div class='center'>";
echo "<form method='post' action='$_SERVER[PHP_SELF]'>";
echo "<table class='tab_cadre_fixe'>";
echo "<tr><th colspan='2'>" . __('Guacamole Configuration') . "</th></tr>";

echo "<tr><td>" . __('Guacamole Server URL') . "</td><td>";
echo "<input type='text' name='guacamole_url' value='" . htmlspecialchars($config['guacamole_url']) . "' size='50'>";
echo "<br><span class='small_space'>" . __('Example: http://guacamole-server:8080/guacamole') . "</span>";
echo "</td></tr>";

echo "<tr><td>" . __('Username') . "</td><td>";
echo "<input type='text' name='username' value='" . htmlspecialchars($config['username']) . "' size='50'>";
echo "</td></tr>";

echo "<tr><td>" . __('Password') . "</td><td>";
echo "<input type='password' name='password' value='' size='50'>";
echo "<br><span class='small_space'>" . __('Leave blank to keep unchanged') . "</span>";
echo "</td></tr>";

echo "<tr><td colspan='2' class='center'>";
echo "<input type='submit' name='update' value='" . _sx('button', 'Update') . "' class='submit'>";
echo "</td></tr>";
echo "</table>";

// Add CSRF token
Html::closeForm();
echo "</div>";

Html::footer();
?>
