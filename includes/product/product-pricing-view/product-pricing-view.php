<?php
// WP_List_Table is not loaded automatically so we need to load it in our application
if (!is_admin()) {
    return;
}

require_once "ajax.php";

if (!class_exists('WP_List_Table')) {
    require_once(ABSPATH . 'wp-admin/includes/screen.php');
    require_once(ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
}

class Product_Pricing_Table_View extends WP_List_Table {

    public $get_list_attribute;

    public function __construct() {
        parent::__construct();
        global $get_list_attribute;
        $this->get_list_attribute = get_list_attribute();
    }


    public function prepare_items() {

        $columns = $this->get_columns();
        $hidden = $this->get_hidden_columns();
        $sortable = $this->get_sortable_columns();
        $data = $this->table_data();

        $currentPage = $this->get_pagenum();
        $totalItems = $data['the_query']->found_posts;
        $perPage = $data['the_query']->posts_per_page ?? 10;
        $this->set_pagination_args(
            array(
                'total_items' => $totalItems,
                'per_page' => $perPage
            )
        );

        $this->_column_headers = array($columns, $hidden, $sortable);
        $this->items = $data['data'];
    }


    /**
     * Override the parent columns method. Defines the columns to use in your listing table
     *
     * @return Array
     */
    public function get_columns() {
        $columns = array(
            'cb' => '<input type="checkbox" class="ahanup_product_pricing_cb" />',
            'id' => 'کد',
            'product_name' => 'نام ',
        );

        $data = $this->table_data();
        $data_main = $data['data'];
        if (isset(reset($data_main)['id'])) {
            $id_product_first = reset($data_main)['id'];
            $list_tax_exist = get_terms_except_product($id_product_first, []);
            if ($list_tax_exist) {
                foreach ($list_tax_exist as $key => $item) {
                    $columns[$item['taxonomy']] = $this->get_list_attribute[$item['taxonomy']];
                }
            }
        }
        $columns['price'] = 'قیمت فعلی';
        $columns['change_price'] = 'قیمت جدید';
        $columns['date_modified'] = 'تاریخ بروزرسانی';
        // $columns['link_markazeahan'] = 'لینک مرکز آهن';
        return $columns;
    }



    /**
     * Define which columns are hidden
     *
     * @return Array
     */
    public function get_hidden_columns() {
        return array('id');
    }

    /**
     * Define the sortable columns
     *
     * @return Array
     */
    public function get_sortable_columns() {
        $sort = array(
            'id' => array('id', false),
            'product_name' => array('product_name', false),
            'link_markazeahan' => array('url_product_markazeahan', false),
            'price' => array('price', false),
            'date_modified' => array('date_modified', false)
        );



        $data = $this->table_data();
        $data_main = $data['data'];
        if (isset(reset($data_main)['id'])) {
            $id_product_first = reset($data_main)['id'];
            $list_tax_exist = get_terms_except_product($id_product_first, []);
            if ($list_tax_exist) {
                foreach ($list_tax_exist as $key => $item) {
                    $sort[$item['taxonomy']] = array($item['taxonomy'], false);
                }
            }
        }
        return $sort;
    }

    /**
     * Get the table data
     *
     * @return Array
     */
    private function table_data() {
        $data = array();
        $orderby = isset($_REQUEST['orderby']) ? sanitize_text_field($_REQUEST['orderby']) : 'id';
        $order = isset($_REQUEST['order']) ? sanitize_text_field($_REQUEST['order']) : 'asc';



        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 10,
            'paged' => $this->get_pagenum(),
        );


        if (isset($_REQUEST['orderby']) && !empty($_REQUEST['orderby'])) {
            if ($_REQUEST['orderby'] == 'date_modified') {
                $args['meta_key'] = 'time_update_price';
                $args['orderby'] = 'meta_value';
            } elseif ($_REQUEST['orderby'] == 'link_markazeahan') {
                $args['meta_key'] = 'url_product_markazeahan';
                $args['orderby'] = 'meta_value';
            } elseif ($_REQUEST['orderby'] == 'price') {
                $args['meta_key'] = 'product_price';
                $args['orderby'] = 'meta_value';
            }
        }

        if (isset($_REQUEST['s']) and trim($_REQUEST['s'])) {
            $args['s'] = trim($_REQUEST['s']);
        }


        $tax_query = array(
            'relation' => 'AND',
        );

        $product_taxonomy = $this->get_list_attribute;
        foreach ($product_taxonomy as $key => $item) {
            if (isset($_REQUEST['filter-' . $key]) && !empty($_REQUEST['filter-' . $key])) {
                array_push(
                    $tax_query,
                    array(
                        'taxonomy' => $key,
                        'field' => 'term_id',
                        'terms' => $_REQUEST['filter-' . $key],
                    )
                );
            }
        }

        $args['tax_query'] = $tax_query;

        $args['order'] = $order;

        $the_query = new WP_Query($args);
        if ($the_query->have_posts()) {
            while ($the_query->have_posts()) {
                $the_query->the_post();
                $id = get_the_ID();
                $list_tax_exist = get_terms_except_product($id, []);
                $name = '<a href="' . get_edit_post_link() . '">' . get_the_title() . '</a>';
                $get_price_change_info = get_price_change_info($id);
                $data[$id] = array(
                    'id' => $id,
                    'product_name' => $name,
                    'link_markazeahan' => get_field("url_product_markazeahan", $id) ? '<a href="' . get_field("url_product_markazeahan", $id) . '" target="_blank">دارد</a>' : '*',
                    'price' => number_format($get_price_change_info->latest_price),
                    'date_modified' => $get_price_change_info->latest_date ? @get_persian_post_date('Y/m/d H:i', $get_price_change_info->latest_date) : ""
                );
                if (!empty($list_tax_exist)) {
                    foreach ($list_tax_exist as $key => $item) {
                        // $data[$id][$item['taxonomy']] = $this->get_table_product_terms($id, $item['taxonomy']);
                        $data[$id][$item['taxonomy']] = $item['name'];
                    }
                }
            }
        }

        return [
            'data' => $data,
            'the_query' => $the_query,
        ];
    }

    /**
     * Define what data to show on each column of the table
     *
     * @param  Array $item        Data
     * @param  String $column_name - Current column name
     *
     * @return Mixed
     */
    public function column_default($item, $column_name) {
        switch ($column_name) {
            case 'id':
            case $column_name:
                return $item[$column_name];
            case 'change_price':
                return '<input type="text" placeholder="قیمت جدید" style="width: 100%;">';
            default:
                $item;
        }
    }



    function column_cb($item) {
        return sprintf(
            '<input type="checkbox" name="%1$s[]" value="%2$s" class="ahanup_product_pricing_cb" />',
            'product',
            $item['id']
        );
    }

    function column_change_price($item) {
        $actions = array("update_price" => '<a class="change-price-link" href="#" data-product-id="' . $item['id'] . '">بروزرسانی</a>');
        return sprintf('%1$s %2$s', '<input type="text" placeholder="قیمت جدید" style="width: 100%;">', $this->row_actions($actions));
    }


    public function get_bulk_actions() {
        $actions = [
            'change_price' => 'تغییر قیمت',
        ];
        return $actions;
    }

    function extra_tablenav($which) {
        $this->custom_filter_form();
        // $this->export_xlsx_form();
        // $this->import_xlsx_form();
        // $this->import_csv_form();
        $this->update_price();
    }



    function get_table_product_terms($product_id, $taxonomy_name) {
        $product_term = get_the_terms($product_id, $taxonomy_name);
        $product_term_items = '';
        if (isset($product_term) && !empty($product_term)) {
            foreach ($product_term as $key => $value) {
                if ($key) {
                    $product_term_items .= ',';
                }
                $product_term_items .= '<a href="' . get_term_link($value->term_id, $value->taxonomy) . '">' . $value->name . '</a>';
            }
        }
        return $product_term_items;
    }


    function export_xlsx_form() {
        $data = $this->table_data();
        $args = $data['the_query']->query;
        unset($args['posts_per_page']);
        unset($args['paged']);
        $args['nopaging'] = true;
?>
        <form action="" method="post" class="alignleft ml-10">
            <input type="submit" class="button" name="export_xlsx" value="export xlsx">
            <input type="hidden" name="args" value='<?= urlencode(json_encode($args)) ?>'>
            <?= csrf_field() ?>
        </form>
    <?php
    }


    function import_xlsx_form() {
    ?>
        <form action="" method="post" enctype="multipart/form-data" class="alignleft form_import_xlsx ml-10">
            <label for="import_xlsx" class="button">import xlsx</label>
            <input id="import_xlsx" type="file" class="fileToUpload" name="import_xlsx" value="import xlsx">
            <?= csrf_field() ?>
        </form>
    <?php
    }

    function import_csv_form() {
    ?>
        <form action="" method="post" enctype="multipart/form-data" class="alignleft form_import_xlsx ml-10">
            <label for="import_csv" class="button">import txt</label>
            <input id="import_csv" type="file" class="fileToUpload" name="import_csv" value="import txt">
            <?= csrf_field() ?>
        </form>
    <?php
    }

    function update_price() {
        $data = $this->table_data();
        $args = $data['the_query']->query;
        unset($args['posts_per_page']);
        unset($args['paged']);
        $args['nopaging'] = true;
    ?>
        <form action="" method="post" class="alignleft ml-10">
            <input class="button" type="submit" name="update_price" value="update price">
            <input type="hidden" name="args" value='<?= urlencode(json_encode($args)) ?>'>
            <?= csrf_field() ?>
        </form>
    <?php
    }





    function custom_filter_form() { ?>
        <div class="alignleft actions bulkactions ListFilterProductPricing">
            <form action="<?php echo admin_url('edit.php'); ?>" method="get">
                <?php
                $product_taxonomy = array(
                    'product_producer',
                    'product_category',
                );
                $data = $this->table_data();
                $data_main = $data['data'];
                if (isset(reset($data_main)['id'])) {
                    $id_product_first = reset($data_main)['id'];
                    $list_tax_exist = get_terms_except_product($id_product_first, ['product_producer', 'product_category']);
                    if ($list_tax_exist) {
                        foreach ($list_tax_exist as $key => $item) {
                            $product_taxonomy[] = $item['taxonomy'];
                        }
                    }
                }

                foreach ($product_taxonomy as $taxonomy_name) {
                ?>
                    <select name="filter-<?= $taxonomy_name ?>" class="SelectFilterProductPricing">
                        <option value="0">نمایش همه
                            <?= @$this->get_list_attribute[$taxonomy_name] ?>
                        </option>
                        <?php
                        $product_taxonomy = get_terms(
                            array(
                                'taxonomy' => $taxonomy_name,
                                'hide_empty' => true,
                            )
                        );
                        foreach ($product_taxonomy as $term_data) : ?>
                            <?php $selected = ($_REQUEST['filter-' . $taxonomy_name] == $term_data->term_id) ? ' selected' : ''; ?>
                            <option value="<?= $term_data->term_id ?>" <?php echo $selected; ?>><?= $term_data->name ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php
                }
                ?>
                <input type="hidden" name="post_type" value="product">
                <input type="hidden" name="page" value="product_pricing">
                <input type="submit" class="button" value="فیلتر">
            </form>
        </div>
    <?php
    }
}


//add product pricing submenu
function add_product_pricing_submenu() {

    add_submenu_page(
        'edit.php?post_type=product',
        'جدول قیمت گذاری محصولات',
        'جدول قیمت گذاری',
        'edit_products',
        'product_pricing',
        'product_pricing_view'
    );
}

function product_pricing_view() {
    echo '<div class="wrap product_pricing_main">';
    ?>
    <h2>جدول قیمت گذاری محصولات</h2>
    <?php
    $product_pricing_table_view = new Product_Pricing_Table_View();
    $product_pricing_table_view->prepare_items();
    ?>
    <form class="d-flex" action="<?php echo admin_url('edit.php'); ?>" method="get" name="product_pricing_search_form">
        <?php
        $product_pricing_table_view->search_box('جستجو محصول', 'search_product_pricing_input_id');
        if (isset($_REQUEST['s']) and trim($_REQUEST['s'])) {
        ?>
            <div><span>جستجو بر اساس:</span><span>
                    <?= trim($_REQUEST['s']) ?>
                </span></div>
        <?php
        }
        ?>
        <input type="hidden" name="post_type" value="product">
        <input type="hidden" name="page" value="product_pricing">
    </form>
<?php
    $product_pricing_table_view->display();
    echo '</div>';
}
add_action('admin_menu', 'add_product_pricing_submenu');



function product_pricing_enqueue_scripts($hook) {
    define('PRICINGVIEW', get_template_directory_uri()  . "/includes/product/product-pricing-view/assets/");

    // Enqueue Select2 JavaScript
    wp_enqueue_script('select2', PRICINGVIEW . '/js/select2.min.js', array('jquery'), '4.1.0', true);

    // Enqueue Select2 CSS
    wp_enqueue_style('select2', PRICINGVIEW . '/css/select2.min.css', array(), '4.1.0');

    // Enqueue Main JavaScript
    wp_enqueue_script('main', PRICINGVIEW . '/js/main.js', array('jquery'), '4.1.0', true);

    // Enqueue Style-Custom CSS
    wp_enqueue_style('style-custom', PRICINGVIEW . '/css/style.css', array(), '4.1.0');

    // Localize your admin script
    wp_localize_script('main', 'theme_data', array('ajax_url' => admin_url('admin-ajax.php')));
}

add_action('admin_enqueue_scripts', 'product_pricing_enqueue_scripts');
