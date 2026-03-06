<?php

Plugin::load('fields', true);

$dropdown = new PluginFieldsRcastatusfieldDropdown();
include GLPI_ROOT . "/front/dropdown.common.php";
