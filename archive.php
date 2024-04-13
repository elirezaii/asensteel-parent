<?php
$taxonomy = get_queried_object()->taxonomy;
?>
<?php if (strpos($taxonomy, 'product_') === 0) { ?>
    <?php get_template_part('templates/template-shop'); ?>
<?php } else { ?>
    <?php get_template_part('templates/template-blog'); ?>
<?php } ?>