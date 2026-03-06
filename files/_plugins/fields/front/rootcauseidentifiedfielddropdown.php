<?php

Plugin::load('fields', true);

$dropdown = new PluginFieldsRootcauseidentifiedfieldDropdown();
include GLPI_ROOT . "/front/dropdown.common.php";
