<?php

Plugin::load('fields', true);

$dropdown = new PluginFieldsDetectionmethodfieldDropdown();
include GLPI_ROOT . "/front/dropdown.common.php";
