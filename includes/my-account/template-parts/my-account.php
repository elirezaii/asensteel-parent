<?php ob_start(); ?>
<?php get_header() ?>
<?php
global $wp_query;
$url = get_url_myaccount($wp_query);
$user_id = get_current_user_id();
?>
<main class="container 2xl m-auto py-12 a-md:py-3 a-md:pt-3">
    <div class="flex items-start gap-7 overflow-hidden lx:flex-col tab:gap-5">
        <?php include(__DIR__ . '/navigation.php'); ?>
        <div class="grow overflow-hidden lx:max-w-full lx:min-w-full">
            <?php include($url); ?>
        </div>
    </div>
</main>
<?php get_template_part("template-parts/responsive-menu") ?>
<?php get_template_part('template-parts/footers/footer-foot') ?>