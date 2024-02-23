<?php if (get_post_type() == false) { ?>
    <?php wp_redirect(home_url()); ?>
<?php } elseif (get_post_type() == 'product') { ?>
    <?php get_template_part('templates/template-shop'); ?>
<?php } else { ?>
    <?php get_template_part('templates/template-blog'); ?>
<?php } ?>