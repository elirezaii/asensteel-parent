<?php ob_start(); ?>
<?php get_header() ?>
<?php
global $wp_query;
$url = get_url_myaccount($wp_query);
$user_id = get_current_user_id();
?>
<div class="bg-[#f7f8fa]">
    <div class="container 2xl flex gap-8 py-12 xl:flex-col">
        <?php include(__DIR__ . '/navigation.php'); ?>
        <div class="flex-grow overflow-hidden">
            <?php include($url); ?>
        </div>
    </div>
</div>

<?php get_template_part('template-parts/footers/footer-foot') ?>