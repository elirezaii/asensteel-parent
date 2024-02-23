<?php
function register_custom_post_statuses($statuses) {
    foreach ($statuses as $status) {
        register_post_status($status['name'], array(
            'label'                     => _x($status['label'], 'post'),
            'label_count'               => _n_noop($status['label'] . ' <span class="count">(%s)</span>', $status['label'] . ' <span class="count">(%s)</span>'),
            'public'                    => true,
            'exclude_from_search'       => false,
            'show_in_admin_all_list'    => true,
            'show_in_admin_status_list' => true
        ));
    }
}

function add_custom_statuses_to_dropdown($statuses) {
    global $post;
    if ($post->post_type != 'shop_order') {
        return false;
    }

    foreach ($statuses as $status) {
        $status_name = $status['name'];
        $status_label = $status['label'];
        $status_condition = ($post->post_status == $status_name) ? "jQuery( '#post-status-display' ).text( '$status_label' );
        jQuery( 'select[name=\"post_status\"]' ).val('$status_name');" : '';

        echo "<script>
        jQuery(document).ready( function() {
            jQuery( 'select[name=\"post_status\"]' ).append( '<option value=\"$status_name\">$status_label</option>' );
            $status_condition
        });
        </script>";
    }
}

function add_custom_statuses_to_quick_edit($statuses) {
    global $post;
    if ($post->post_type != 'shop_order') {
        return false;
    }

    foreach ($statuses as $status) {
        $status_name = $status['name'];
        $status_label = $status['label'];

        echo "<script>
        jQuery(document).ready( function() {
            jQuery( 'select[name=\"_status\"]' ).append( '<option value=\"$status_name\">$status_label</option>' );
        });
        </script>";
    }
}

function display_custom_archive_states($states, $statuses) {
    global $post;
    $arg = get_query_var('post_status');

    foreach ($statuses as $status) {
        $status_name = $status['name'];
        $status_label = $status['label'];

        if ($arg != $status_name && $post->post_status == $status_name) {
            echo "<script>
            jQuery(document).ready( function() {
                jQuery( '#post-status-display' ).text( '$status_label' );
            });
            </script>";
            return array($status_label);
        }
    }
    return $states;
}

function get_list_order_status() {
    return array(
        'af-awaiting-call' => array('name' => 'af-awaiting-call', 'label' => 'در انتظار تماس کارشناس', 'color' => 'yellow'),
        'af-called' => array('name' => 'af-called', 'label' => 'تماس گرفته شده', 'color' => 'green'),
        'af-processing' => array('name' => 'af-processing', 'label' => 'در حال انجام', 'color' => 'blue'),
        'af-awaiting-payment' => array('name' => 'af-awaiting-payment', 'label' => 'در انتظار پرداخت', 'color' => 'yellow'),
        'af-delivered' => array('name' => 'af-delivered', 'label' => 'تحویل داده شده', 'color' => 'green'),
    );
}
// Define custom statuses
$custom_statuses = get_list_order_status();

// Register custom statuses
add_action('init', function () use ($custom_statuses) {
    register_custom_post_statuses($custom_statuses);
});

// Add custom statuses to dropdowns
add_action('post_submitbox_misc_actions', function () use ($custom_statuses) {
    add_custom_statuses_to_dropdown($custom_statuses);
});

// Add custom statuses to quick edit
add_action('admin_footer-edit.php', function () use ($custom_statuses) {
    add_custom_statuses_to_quick_edit($custom_statuses);
});

// Display custom archive states
add_filter('display_post_states', function ($states) use ($custom_statuses) {
    return display_custom_archive_states($states, $custom_statuses);
});
