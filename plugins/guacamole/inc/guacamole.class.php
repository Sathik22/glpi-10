<?php
if (!defined('GLPI_ROOT')) {
    define('GLPI_ROOT', dirname(dirname(dirname(__FILE__))) . '/');
}
include_once(GLPI_ROOT . '/inc/includes.php');

class PluginGuacamoleGuacamole extends CommonGLPI
{
    static $rightname = 'computer';

    static function getTypeName($nb = 0)
    {
        return __('Guacamole Remote Desktop');
    }

    // Add tab on both Computer and Ticket
    function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        // show on Computers AND Tickets
        return self::createTabEntry(__('Remote Desktop'));
    }

    // Display tab content for Computer or Ticket
    static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        // If Computer -> show its iframe
        if ($item->getType() == 'Computer') {
            self::showGuacamoleIframe($item);
        } elseif ($item->getType() == 'Ticket') {
            // For Tickets, show multi-dropdown of attached computers and iframe
            self::showGuacamoleForTicket($item);
        }
        return true;
    }

    /**
     * Load config from DB table glpi_plugin_guacamole_configs
     * expected fields: guacamole_url, username, password, auth_backend (optional)
     */
    static function getGuacamoleConfig()
    {
        global $DB;
        try {
            if (!$DB->tableExists('glpi_plugin_guacamole_configs')) {
                return [];
            }
            $res = $DB->request([
                'FROM' => 'glpi_plugin_guacamole_configs',
                'LIMIT' => 1
            ]);
            $current = $res->current();
            if (!$current) {
                return [];
            }
            return $current;
        } catch (\Throwable $e) {
            error_log("getGuacamoleConfig: Database error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Authenticate with Guacamole REST API (assumes the guacamole server provides /api/tokens or similar)
     * You may need to adapt to your Guacamole deployment's auth endpoint.
     */
    static function getGuacamoleAuth()
    {
        $config = self::getGuacamoleConfig();
        if (empty($config['guacamole_url']) || empty($config['username']) || empty($config['password'])) {
            error_log("getGuacamoleAuth: missing configuration (guacamole_url, username, password)");
            return null;
        }

        $url = rtrim($config['guacamole_url'], '/') . '/api/tokens';

        $post = http_build_query([
            'username' => $config['username'],
            'password' => $config['password'],
            'guacDataSource' => $config['auth_backend'] ?? 'mysql'
        ]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        if ($response === false) {
            error_log("getGuacamoleAuth: cURL error: " . curl_error($ch));
            curl_close($ch);
            return null;
        }
        curl_close($ch);

        $decoded = json_decode($response, true);
        if (!is_array($decoded) || empty($decoded['authToken'])) {
            error_log("getGuacamoleAuth: Invalid response: " . substr($response, 0, 500));
            return null;
        }
        return $decoded;
    }


    /**
     * Retrieve list of Guacamole connections for an authenticated session.
     * This implementation expects Guacamole REST at /api/session/data/{dataSource}/connections
     */
static function getGuacamoleConnections($auth)
{
    $config = self::getGuacamoleConfig();
    if (empty($auth) || empty($config['guacamole_url'])) {
        return [];
    }

    // Use auth_backend from config (mysql, postgresql, ldap, etc.)
    $datasource = $config['auth_backend'] ?? 'default';

    $url = rtrim($config['guacamole_url'], '/') . "/api/session/data/$datasource/connections?token=" . $auth['authToken'];

    $ch = curl_init($url);
    $headers = [
        'Content-Type: application/json'
    ];
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);

    $decoded = json_decode($response, true);
    if (!is_array($decoded)) {
        return [];
    }

    return $decoded;
}

    /**
     * Find a Guacamole connection by hostname or IP in the connection parameters.
     * Returns the connection id or null.
     */
    static function findConnectionForHost($connections, $hostname, $ip)
    {
        foreach ($connections as $c) {
            // connection params may be in c['parameters'] or c['name'] fields depending on Guacamole version
            $name = $c['name'] ?? '';
            $params = $c['parameters'] ?? [];
            $hostnameParam = '';
            if (is_array($params)) {
                foreach ($params as $k => $v) {
                    if (stripos($v, $hostname) !== false || stripos($v, $ip) !== false) {
                        return $c['identifier'] ?? $c['id'] ?? null;
                    }
                }
            }
            // fallback: name contains host
            if (!empty($name) && (stripos($name, $hostname) !== false || stripos($name, $ip) !== false)) {
                return $c['identifier'] ?? $c['id'] ?? null;
            }
        }
        return null;
    }

    /**
     * Show iframe for a Computer (expects CommonGLPI Computer object)
     * or for a Ticket (handled by showGuacamoleForTicket)
     */
    static function showGuacamoleIframe(CommonGLPI $item)
    {
        // Determine computer object (if a Computer)
        if ($item->getType() !== 'Computer') {
            echo '<div>' . __('Invalid item for showGuacamoleIframe') . '</div>';
            return;
        }

        $computer_id = $item->getID();
        $computer = new Computer();
        if (!$computer->getFromDB($computer_id)) {
            echo '<div>' . __('Computer not found') . '</div>';
            return;
        }

        $hostname = $computer->fields['name'] ?? '';
        $ip_address = $computer->fields['otherserial'] ?? '';

        // Get config and auth
        $config = self::getGuacamoleConfig();
        $auth = self::getGuacamoleAuth();
        if (!$auth) {
            echo '<div>' . __('Failed to authenticate with Guacamole - check plugin configuration') . '</div>';
            return;
        }

        // Get connections
        $connections = self::getGuacamoleConnections($auth);
        $connection_id = self::findConnectionForHost($connections, $hostname, $ip_address);

        // Output UI: Connect / Disconnect + iframe
        echo "<div id='guac-wrapper'>";
        echo "<div style='margin-bottom:10px;'>";
        if ($connection_id) {
            // Connect button
            echo "<button class='button' type='button' onclick=\"connectGuac('$connection_id')\">" . __('Connect') . "</button> ";
            echo "<button class='button' type='button' onclick='disconnectGuac()'>" . __('Disconnect') . "</button>";
        } else {
            echo "<div class='b' style='color:orange;'>" . __('No matching Guacamole connection found for this computer') . "</div>";
        }
        echo "</div>";

        // iframe container
        echo "<div id='guac-frame-wrap' style='display:block;'>";
        echo "<iframe id='guac-frame' src='' style='width:100%; height:600px; border:1px solid #ccc; display:none;'></iframe>";
        echo "</div>";

        // JS: build a Guacamole access URL using the Guacamole webapp with the connection identifier
        // The exact URL format may depend on your Guacamole deployment; common pattern:
        // {guac_url}/#/client/{connectionIdentifier}?token={authToken}
        $guac_base = rtrim($config['guacamole_url'] ?? '', '/');
        $token = $auth['authToken'] ?? '';

        // Provide JS for connect/disconnect
        echo "<script>
            function connectGuac(connId) {
                var base = " . json_encode($guac_base) . ";
                var token = " . json_encode($token) . ";
                // If your Guacamole uses hash client id URL, adapt below
                var url = base + '/#/client/' + encodeURIComponent(connId) + '?token=' + encodeURIComponent(token);
                var frame = document.getElementById('guac-frame');
                frame.src = url;
                frame.style.display = 'block';
            }
            function disconnectGuac() {
                var frame = document.getElementById('guac-frame');
                frame.src = '';
                frame.style.display = 'none';
            }
            </script>";

        echo "</div>"; // wrapper
    }

    /**
     * For Tickets: show multi-dropdown of attached Computers and allow Connect/Disconnect
     */
    static function showGuacamoleForTicket(CommonGLPI $item)
    {
        if ($item->getType() != 'Ticket') {
            echo '<div>' . __('Invalid item for showGuacamoleForTicket') . '</div>';
            return;
        }
        $ticket_id = $item->getID();
        global $DB;

        // Find attached items of type Computer in glpi_tickets_items (GLPI typical table)
        $attached = [];
        try {
            $sql = "SELECT items_id FROM `glpi_items_tickets` WHERE `tickets_id` = " . intval($ticket_id) . " AND `itemtype` = 'Computer'";
            foreach ($DB->query($sql) as $r) {
                $attached[] = intval($r['items_id']);
            }
        } catch (\Throwable $e) {
            // fallback: try glpi_ticketitems or another table if structure differs
            error_log("showGuacamoleForTicket DB query failed: " . $e->getMessage());
        }

        if (empty($attached)) {
            echo '<div>' . __('No Assets attached to this ticket') . '</div>';
            return;
        }

        // Build selector with computer names
        $computers = [];
        foreach ($attached as $cid) {
            $c = new Computer();
            if ($c->getFromDB($cid)) {
                $computers[$cid] = $c->fields['name'] ?? ("#{$cid}");
            }
        }

        if (empty($computers)) {
            echo '<div>' . __('No valid Assets found for attached items') . '</div>';
            return;
        }

        $config = self::getGuacamoleConfig();
        $auth = self::getGuacamoleAuth();
        if (!$auth) {
            echo '<div>' . __('Failed to authenticate with Guacamole - check plugin configuration') . '</div>';
            return;
        }

        // Get connections list once and reuse
        $connections = self::getGuacamoleConnections($auth);

        // UI: multi-select + Connect/Disconnect + iframe
        echo "<div id='guac-ticket-wrapper'>";
        echo "<form id='guac-ticket-form' onsubmit='return false;'>";
        echo "<label><strong>" . __('Select computer(s) to connect') . "</strong></label><br/>";
        echo "<select id='guac-computer-select' multiple size='6' style='width:50%;'>";
        foreach ($computers as $id => $name) {
            echo "<option value='" . intval($id) . "'>" . htmlspecialchars($name) . " (id:" . intval($id) . ")</option>";
        }
        echo "</select><br/><br/>";
        //echo "<button style='background-color:#007bff class='button' type='button' onclick='guacConnectSelected()'>" . __('Connect') . "</button> ";
        echo "<button class='button' type='button' onclick='guacConnectSelected()' style='background-color:#2F3F64; color:white; border:none; padding:5px 15px; margin-right:5px;'>"
    . __('Connect') . "</button> ";
        //echo "<button class='button' type='button' onclick='guacDisconnectAll()'>" . __('Disconnect') . "</button>";
        echo "<button class='button' type='button' onclick='guacDisconnectAll()' style='background-color:#DB6B57; color:white; border:none; padding:5px 15px;'>"
    . __('Disconnect') . "</button>";
        echo "</form>";

        // iframe container
        echo "<div id='guac-ticket-frame' style='margin-top:10px;'>";
        echo "<iframe id='guac-ticket-iframe' src='' style='width:100%; height:600px; border:1px solid #ccc; display:none;'></iframe>";
        echo "</div>";

        // JS: for selected computers we will find matching Guacamole connection IDs by name/ip
        $guac_base = rtrim($config['guacamole_url'] ?? '', '/');
        $token = $auth['authToken'] ?? '';

        // Build a mapping of computer_id => best matching connection id (by searching connections)
        $map = [];
        foreach ($computers as $cid => $cname) {
            // minimal: try to find by name within connections
            $found = null;
            foreach ($connections as $conn) {
                $connName = $conn['name'] ?? '';
                $identifier = $conn['identifier'] ?? ($conn['id'] ?? '');
                if ($identifier && stripos($connName, $cname) !== false) {
                    $found = $identifier;
                    break;
                }

                // check parameters if available
                if (isset($conn['parameters']) && is_array($conn['parameters'])) {
                    foreach ($conn['parameters'] as $p) {
                        if (stripos($p, $cname) !== false) {
                            $found = $identifier;
                            break 2;
                        }
                    }
                }
            }
            $map[intval($cid)] = $found;
        }

        // JS structure for map
        echo "<script>
            var guacBase = " . json_encode($guac_base) . ";
            var guacToken = " . json_encode($token) . ";
            var guacMap = " . json_encode($map) . ";

            function guacConnectSelected() {
                var sel = document.getElementById('guac-computer-select');
                var selected = Array.from(sel.selectedOptions).map(o => o.value);
                if (!selected.length) {
                    alert('" . addslashes(__('Please select at least one computer')) . "');
                    return;
                }
                // Connect the first selected in iframe and open others in new windows (if any)
                var first = selected[0];
                var connId = guacMap[first];
                if (!connId) {
                    alert('" . addslashes(__('No Guacamole connection found for selected Assets(s)')) . "');
                    return;
                }
                var url = guacBase + '/#/client/' + encodeURIComponent(connId) + '?token=' + encodeURIComponent(guacToken);
                var frame = document.getElementById('guac-ticket-iframe');
                frame.src = url;
                frame.style.display = 'block';

                // if multiple selected, open other connections in new windows/tabs
                if (selected.length > 1) {
                    for (var i=1;i<selected.length;i++) {
                        var id = selected[i];
                        var cid = guacMap[id];
                        if (cid) {
                            var url2 = guacBase + '/#/client/' + encodeURIComponent(cid) + '?token=' + encodeURIComponent(guacToken);
                            window.open(url2, '_blank');
                        }
                    }
                }
            }

            function guacDisconnectAll() {
                var frame = document.getElementById('guac-ticket-iframe');
                frame.src = '';
                frame.style.display = 'none';
            }
        </script>";

        echo "</div>"; // wrapper
    }

    /**
     * Example: Add remote desktop button to tickets on item update hook
     * (left here in case you want to add a quick button elsewhere)
     */
    static function addRemoteButton($item)
    {
        if ($item->getType() == 'Ticket') {
            // We prefer the tab approach; leave this as a simple button if needed
            echo "<form action='" . Toolbox::getItemTypeFormURL('PluginGuacamoleGuacamole') . "' method='post'>";
            echo Html::hidden('_glpi_csrf_token', ['value' => Session::getNewCSRFToken()]);
            echo "<input type='submit' class='submit' value='" . __('Open Remote Desktop') . "' />";
            echo "</form>";
        }
    }
}
?>