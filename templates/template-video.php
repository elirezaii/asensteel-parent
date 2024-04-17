<?php
/* template name: video */
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$search = get_query_var('search');
$term = get_queried_object();
$list_link_bpv = get_field("list_link_bpv", "option");
$title_main = $term->post_title;
$args = array(
	'post_type' => 'video',
	'paged' => $paged,
	'posts_per_page' => 9,
	'post_status ' => 'publish',
);
if (isset($search) && !empty($search)) {
	$args["s"] = esc_attr($search);
	$title_main = "جست و جو شده برای : $search : ";
}
if (isset($term->term_id) && !empty($term->term_id)) {
	$args['tax_query'] = array(
		array(
			'taxonomy' => $term->taxonomy,
			'field' => 'term_id',
			'terms' => $term->term_id,
		),
	);
	$title_main = $term->name;
}
$list_posts = new WP_Query($args);
?>
<?php get_header(); ?>
<div class="container 2xl m-auto">
	<div class="border-y border-[#e2eeee] pt-12 mt-12 ml:pt-6 ml:mt-0 ml:border-none">
		<div class="flex items-center gap-7 pb-10 lx:flex-wrap ml:pb-5 ml:gap-4">
			<div>
				<nav aria-label="breadcrumbs" class="rank-math-breadcrumb mb-3">
					<?= custom_display_breadcrumb() ?>
				</nav>
				<div class="flex items-center gap-8">
					<span class='text-[29px] text-[#233564] font-bold line-clamp-1 ml:text-[20px]'><?= @esc_attr($title_main) ?></span>
					<span class="flex items-center gap-3 text-[12px] text-[#8ba5a5] whitespace-nowrap a-sm:hidden">
						صفحه
						<span class="text-[15px]"><?= @esc_attr($paged) ?></span>
						از
						صفحه
						<span class="text-[15px]"><?= $list_posts->max_num_pages ?></span>
					</span>
				</div>
			</div>
			<form action="" class='rounded-[20px] bg-[#eaf1f1] min-w-[260px] mr-auto a-md:w-full'>
				<input name="search" value="<?= @esc_attr($search)  ?>" type="text" class='text-[13px] text-[#8da5a5] font-bold bg-transparent focus:outline-none px-6 py-5 w-full a-md:py-4' placeholder="برای جستجو کلمه مورد نظر را وارد نمایید ....">
			</form>
			<?php if (isset($list_link_bpv) && !empty($list_link_bpv)) { ?>
				<div class="list-media-blog flex items-center gap-1 tab:w-full">
					<?php foreach ($list_link_bpv as $key => $value) {
					?>
						<a href="<?= @esc_attr($value['url']) ?>" class="rounded-[20px] bg-white flex items-center gap-5 p-[17px] text-[13px] text-[#6c8c8c] tab:px-3 tab:grow <?= compare_urls($value['url']) ? 'active' : '' ?>">
							<?= @esc_attr($value['title']) ?>
							<i class="icon-<?= @esc_attr($key) ?> text-[18px] text-[#b2d3d3]"></i>
						</a>
					<?php } ?>
				</div>
			<?php } ?>
		</div>
	</div>
</div>
<div class=" py-12 ml:py-4">
	<main class="container 2xl m-auto">
		<?php if ($list_posts->have_posts()) { ?>
			<div class="grid grid-cols-3 gap-x-7 gap-y-11 mb-14 a-xl:grid-cols-2 a-lg:gap-x-3 a-lg:gap-y-5 ml:grid-cols-2 a-sm:grid-cols-1 ml:mb-8">
				<?php while ($list_posts->have_posts()) {
					$list_posts->the_post();
				?>
					<?php get_template_part('template-parts/cards/card', 'video'); ?>
				<?php } ?>
			</div>
			<?= custom_pagination($list_posts) ?>
		<?php
			wp_reset_query();
			wp_reset_postdata();
		} else { ?>
			<?php print_msg("هیچ مقاله یافت نشد", $type = 'success') ?>
		<?php } ?>
	</main>
</div>

<?php get_footer() ?>