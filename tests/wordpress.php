<?php
// Run after WordPress loads with the plugin active, on a disposable installation.
if (!function_exists('render_block_classic_menu')) throw new Exception('Plugin render callback missing');
$menu = wp_create_nav_menu('Fixture ' . wp_generate_uuid4());
if (is_wp_error($menu)) throw new Exception($menu->get_error_message());
try {
    $item = wp_update_nav_menu_item($menu, 0, ['menu-item-title' => 'Fixture link', 'menu-item-url' => 'https://example.org/fixture', 'menu-item-status' => 'publish']);
    if (is_wp_error($item)) throw new Exception($item->get_error_message());
    $out = render_block_classic_menu(['menu' => $menu, 'anchor' => 'fixture-menu', 'className' => 'fixture-class']);
    foreach (['Fixture link', 'https://example.org/fixture', 'fixture-menu', 'fixture-class'] as $s) if (strpos($out, $s) === false) throw new Exception('Missing ' . $s . ': ' . $out);
    echo "PASS: classic menu block renders selected menu, link, anchor and class\n";
} finally { wp_delete_nav_menu($menu); }
