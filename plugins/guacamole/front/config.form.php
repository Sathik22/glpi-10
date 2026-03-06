<?php
include('../../../inc/includes.php');

Session::checkRight("config", UPDATE);

global $DB;
$result = $DB->request([
    'FROM'  => 'glpi_plugin_guacamole_configs',
    'LIMIT' => 1
]);

$current = $result->current() ?: [
    'guacamole_url' => '',
    'username'      => '',
    'password'      => '',
    'auth_backend'  => 'mysql'
];

// Save config on POST
if (isset($_POST['update'])) {
    Session::validateCSRF($_POST['_glpi_csrf_token']);   // ✅ CSRF check

    $data = [
        'guacamole_url' => $_POST['guacamole_url'] ?? '',
        'username'      => $_POST['username'] ?? '',
        'password'      => $_POST['password'] ?? '',
        'auth_backend'  => $_POST['auth_backend'] ?? 'mysql'
    ];

    if ($result->count() > 0) {
        $DB->update('glpi_plugin_guacamole_configs', $data, ['1' => '1']);
    } else {
        $DB->insert('glpi_plugin_guacamole_configs', $data);
    }

    Session::addMessageAfterRedirect(__('Configuration updated successfully', 'guacamole'));
    Html::back();
}

Html::header(__('Guacamole Configuration', 'guacamole'), $_SERVER['PHP_SELF'], 'config', 'plugins');

echo "<div class='center'>";

// ✅ CSRF token
$token = Session::getNewCSRFToken();

echo "<form method='post' action='" . $_SERVER['PHP_SELF'] . "'>";
echo Html::hidden('_glpi_csrf_token', ['value' => $token]);

echo "<table class='tab_cadre_fixe'>";

echo "<tr class='tab_bg_1'><td>" . __('Guacamole URL', 'guacamole') . "</td>
      <td><input type='text' name='guacamole_url' size='50'
           value='" . Html::cleanInputText($current['guacamole_url']) . "'></td></tr>";

echo "<tr class='tab_bg_1'><td>" . __('Username', 'guacamole') . "</td>
      <td><input type='text' name='username' size='30'
           value='" . Html::cleanInputText($current['username']) . "'></td></tr>";

echo "<tr class='tab_bg_1'><td>" . __('Password', 'guacamole') . "</td>
      <td><input type='password' name='password' size='30'
           value='" . Html::cleanInputText($current['password']) . "'></td></tr>";

echo "<tr class='tab_bg_1'><td>" . __('Auth Backend', 'guacamole') . "</td>
      <td><select name='auth_backend'>
            <option value='mysql' " . ($current['auth_backend'] === 'mysql' ? 'selected' : '') . ">MySQL</option>
            <option value='postgresql' " . ($current['auth_backend'] === 'postgresql' ? 'selected' : '') . ">PostgreSQL</option>
            <option value='ldap' " . ($current['auth_backend'] === 'ldap' ? 'selected' : '') . ">LDAP</option>
          </select></td></tr>";

echo "<tr class='tab_bg_2'><td colspan='2' class='center'>
        <input type='submit' name='update' class='submit' value='" . __('Save') . "'>
      </td></tr>";

echo "</table>";
echo "</form>";
echo "</div>";

Html::footer();

