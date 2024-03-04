<?php
function wo_api_register_style() {
    wp_register_style('main-css-fonts', THEME_URL . "/includes/font-wp-admin/assets/css/style.css");
    wp_enqueue_style('main-css-fonts');
}
add_action('admin_enqueue_scripts', 'wo_api_register_style');
