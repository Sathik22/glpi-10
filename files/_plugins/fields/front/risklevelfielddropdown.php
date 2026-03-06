<?php

Plugin::load('fields', true);

$dropdown = new PluginFieldsRisklevelfieldDropdown();
include GLPI_ROOT . "/front/dropdown.common.php";
