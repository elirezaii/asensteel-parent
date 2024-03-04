<?php
add_menu_page(
    'پشتیبانی',
    'پشتیبانی',
    'support',
    $this->plugin_name . '_all',
    array($this, 'display_plugin_all_tickets_page'),
    'dashicons-sos'
);
