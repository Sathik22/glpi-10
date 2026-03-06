<?php

function plugin_init_subscriptioncheck() {
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['cron']['subscriptioncheck'] = ['PluginSubscriptioncheckTask', 'cron'];
}

function plugin_version_subscriptioncheck() {
    return [
        'name'           => 'Subscription Check',
        'version'        => '1.0.0',
        'author'         => 'Akif sayed',
        'license'        => 'GPLv2+',
        'homepage'       => '',
        'minGlpiVersion' => '10.0.18',
        'csrf_compliant' => 'true',  
    ];
}

function plugin_subscriptioncheck_check_prerequisites() {
    return true;
}

function plugin_subscriptioncheck_check_config($verbose = false) {
    return true;
}

function plugin_subscriptioncheck_install() {
    return true;
}

function plugin_subscriptioncheck_uninstall() {
    return true;
}

