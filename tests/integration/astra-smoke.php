<?php
// Run against a WordPress test site with: wp eval-file tests/integration/astra-smoke.php
if (!defined('WP_CLI') || !WP_CLI) {
    exit;
}

require_once ABSPATH . 'wp-admin/includes/plugin.php';
if (get_template() !== 'astra') {
    WP_CLI::error('Activate Astra or an Astra child theme before running this check.');
}

$loaded = false;
foreach (get_plugins() as $file => $metadata) {
    if (basename($file) === 'plugin-notation-jeux.php' && is_plugin_active($file)) {
        $loaded = true;
        break;
    }
}
if (!$loaded || !(shortcode_exists('bloc_notation_jeu'))) {
    WP_CLI::error('WP-Notation-Jeux did not initialize under Astra.');
}
WP_CLI::success('WP-Notation-Jeux initialized under Astra.');
