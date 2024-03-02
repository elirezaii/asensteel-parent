<?php
/* template name: صفحه اصلی  */
get_header();
?>
<?php get_template_part('template-parts/poupup-add-product'); ?>
<main class="container 2xl m-auto py-12 a-md:py-8 a-md:pt-6">
    <?php echo ahan_layouts_page_builder(); ?>
</main>
<?php get_footer(); ?>