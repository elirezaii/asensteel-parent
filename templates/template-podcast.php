<?php
/* template name: podcast */
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$search = get_query_var('search');
$term = get_queried_object();
$list_link_bpv = get_field("list_link_bpv", "option");
$list_category = get_field("list_category_podcast", "option");
$title_main = $term->post_title;
if (!is_singular('podcast')) {
	$args = array(
		'post_type' => 'podcast',
		'paged' => $paged,
		'posts_per_page' => 8,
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
} else {
	$args = array(
		'post_type' => 'podcast',
		'post__in' => array(get_the_ID()),
	);
}
$list_posts = new WP_Query($args);
?>
<?php get_header(); ?>
<div class="container 2xl m-auto">
	<div class="border-t border-[#e2eeee] pt-12 mt-12 ml:pt-6 ml:mt-0 ml:border-none">
		<div class="flex items-center gap-7 lx:flex-wrap ml:gap-4">
			<div class="ml-auto">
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
			<?php if (isset($list_category) && !empty($list_category)) { ?>
				<div class="select-vip normal blog min-w-[240px] tab:min-w-full">
					<div class="select-onclick hidden flex items-center justify-between text-[13px] border rounded-lg">
						<span class="text text-[13px] text-[#6c8c8c] font-bold">
							همه
						</span>
						<i class="icon-arrow-btn text-[7px] text-[#233564]"></i>
					</div>
					<ul class="tab-title home flex items-center">
						<?php foreach ($list_category as $key => $item) {
							$term_c = get_term($item);
						?>
							<?php if (isset($term_c) && !empty($term_c)) { ?>
								<li class="item <?= $term->term_id == $term_c->term_id ? 'active' : '' ?>">
									<a class="item-css" href="<?= get_term_link($term_c) ?>"><?= @esc_attr($term_c->name) ?></a>
								</li>
							<?php } ?>
						<?php } ?>
					</ul>
				</div>
			<?php } ?>
			<form action="" class='rounded-[20px] bg-[#eaf1f1] min-w-[260px] a-md:w-full'>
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
<div class="py-12 ml:py-4">
	<main class="container 2xl m-auto">
		<?php if ($list_posts->have_posts()) {
			$i = 0;
			$sidebar_id = $_GET['post_id'] ?? $list_posts->posts[0]->ID;
			$prev_post_special = null;
			$next_post_special = null;
		?>
			<div class="flex items-start gap-6 a-lg:flex-col-reverse ml:gap-3">
				<div class="grow a-lg:w-full">
					<ul class="list-items-podcast flex flex-col gap-4 ml:gap-2">
						<?php while ($list_posts->have_posts()) {
							$list_posts->the_post();
							if ($sidebar_id == get_the_ID()) {
								$prev_post_special = $list_posts->posts[$i - 1]->ID ?? null;
								$next_post_special = $list_posts->posts[$i + 1]->ID ?? null;
							}
						?>
							<?php get_template_part('template-parts/cards/card', 'podcast'); ?>
						<?php $i++;
						} ?>
					</ul>
				</div>
				<div class="rounded-[30px]  min-w-[435px] max-w-[435px] border border-[#e3eeee] px-10 pt-24 pb-11 overflow-hidden a-lg:max-w-full a-lg:min-w-full ml:pt-6 ml:pb-4 ml:px-4 ml:rounded-xl">
					<?php get_template_part("template-parts/sidebar-podcast-archive", null, ['post_id' => $sidebar_id, 'prev_post_special' => $prev_post_special, 'next_post_special' => $next_post_special]) ?>
				</div>
			</div>
			<div class="mt-5">
				<?= custom_pagination($list_posts) ?>
			</div>
		<?php
			wp_reset_query();
			wp_reset_postdata();
		} else { ?>
			<?php print_msg("هیچ پادکستی یافت نشد", $type = 'success') ?>
		<?php } ?>
	</main>
</div>
<?php get_footer() ?>