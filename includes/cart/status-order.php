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
        'af-awaiting-call' => array('name' => 'af-awaiting-call', 'label' => 'در حال بررسی', 'step' => 'بررسی درخــواست توسط کارشناسان', 'color' => 'yellow', 'icon' => "call"),
        'af-invoice-issuance' => array('name' => 'af-invoice-issuance', 'label' => 'صدور پیش فاکتور', 'step' => 'صدور پیش فاکتــــــــــور', 'color' => 'blue', 'icon' => "upload"),
        'af-prepayment' => array('name' => 'af-prepayment', 'label' => 'پرداخت پیــش پرداخت', 'step' => 'پرداخت آنلاین پیــش پرداخت', 'color' => 'yellow', 'icon' => "wallet"),
        'af-coordination-settlement' => array('name' => 'af-coordination-settlement', 'label' => 'تســویه بـــار', 'step' => 'تایید سفارش و تســویه بـــار', 'color' => 'green', 'icon' => "download"),
        'af-loading' => array('name' => 'af-loading', 'label' => 'بارگیری و حمل کالا', 'step' => 'بارگیری و حمل کالا (صـدور بــــارنــــامه)', 'color' => 'green', 'icon' => "map"),
        'af-official-bill' => array('name' => 'af-official-bill', 'label' => 'صدور فاکتور رســـمی', 'step' => 'صدور فاکتور رســـمی', 'color' => 'green', 'icon' => "map"),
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




// Add a new meta box to the shop_order post type
function add_custom_meta_box() {
    add_meta_box(
        'order_status_meta_box', // Meta box ID
        'مراحل سفارش', // Meta box title
        'display_order_status_meta_box', // Function to display meta box content
        'shop_order', // Post type (shop_order post type)
        'side', // Location to display the meta box (normal, side, advanced)
        'default' // Priority of displaying the meta box (high, core, default, low)
    );
}
add_action('add_meta_boxes', 'add_custom_meta_box');

// Function to display meta box content
function display_order_status_meta_box($post) {
    // Create a button to display the invoice
    $custom_statuses = get_list_order_status();
    if ($custom_statuses) {
?>
        <select name="status_shop_order" id="" style="width: 100%;">
            <?php foreach ($custom_statuses as $key => $value) {
            ?>
                <option value="<?= @esc_attr($value['name']) ?>" <?= $value['name'] == $post->post_status ? 'selected' : '' ?>><?= @esc_attr($value['label']) ?></option>
            <?php } ?>
        </select>
<?php
    }
}
// Change the position of the meta box to display it under the save draft button
function move_order_status_meta_box() {
    add_meta_box('order_status_meta_box', 'مراحل سفارش', 'display_order_status_meta_box', 'shop_order', 'side', 'default');
}
add_action('add_meta_boxes', 'move_order_status_meta_box');


function modify_post_before_save($post_id) {
    // Check if this is a shop_order post
    if (get_post_type($post_id) === 'shop_order') {
        // Check if status_shop_order exists in $_POST
        if (isset($_POST['status_shop_order'])) {
            global $wpdb;

            // Sanitize and modify the value of status_shop_order
            $order_status = sanitize_text_field($_POST['status_shop_order']);

            // Update post status using SQL query
            $wpdb->update(
                $wpdb->posts,
                array('post_status' => $order_status),
                array('ID' => $post_id)
            );
        }
    }
}
add_action('save_post', 'modify_post_before_save');
