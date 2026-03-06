<?php

Plugin::load('fields', true);

$dropdown = new PluginFieldsSeverityfieldDropdown();
include GLPI_ROOT . "/front/dropdown.common.php";
