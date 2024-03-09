<?php
/* template name: podcast */
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$search = get_query_var('search');
$term = get_queried_object();
$list_link_bpv = get_field("list_link_bpv", "option");
$title_main = $term->post_title;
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
	$title_main = $term->cat_name;
}
$list_posts = new WP_Query($args);
?>
<?php get_header(); ?>
<div class="container 2xl m-auto">
	<div class="border-t border-[#e2eeee] pt-12 mt-12 ml:pt-6 ml:mt-0 ml:border-none">
		<div class="flex items-center gap-7 lx:flex-wrap ml:gap-4">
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
						<a href="<?= @esc_attr($value['url']) ?>" class="rounded-[20px] bg-white flex items-center gap-5 p-[17px] text-[13px] text-[#6c8c8c] tab:px-3 tab:grow">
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
			$list_posts
			?>
			<div class="flex items-start gap-6 a-lg:flex-col-reverse ml:gap-3">
				<div class="grow a-lg:w-full">
					<ul class="list-items-podcast flex flex-col gap-4 ml:gap-2">
						<?php while ($list_posts->have_posts()) {
							$list_posts->the_post();
							$parts = get_field("parts", get_the_ID());
						?>
							<li class="item rounded-[16px] border border-[#e7f2f2] bg-white p-5 pl-10 flex items-stretch gap-9 ml:px-4 ml:py-4 ml:gap-3">
								<div class="w-[51px] h-[51px] bg-[#93adad] rounded-[9px]">
									<?= get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'object-cover']) ?>
								</div>
								<div class="flex flex-col justify-between">
									<div class="flex items-center gap-8 ml:gap-4">
										<?php if (isset($parts) && !empty($parts)) { ?>
											<span class='text-[12px] text-[#97b6b6] font-bold'>پادکست شماره
												<?= @esc_attr($parts) ?></span>
										<?php } ?>
										<span class='text-[12px] text-[#97b6b6] font-bold'><?= get_the_date('d . m . Y', get_the_ID()) ?></span>
									</div>
									<span class='text-[16px] text-[#233564] font-bold line-clamp-1 ml:text-[13px]'>
										<?php the_title() ?>
									</span>
								</div>
								<div class="mr-auto text-[14px] text-[#9eb6b6] flex items-center gap-6 cursor-pointer ml:text-[13px]">
									<span class="ml:hidden">پخش پادکست</span>
									<i class="icon-play text-[17px] text-[#c2d8d8]"></i>
								</div>
							</li>
						<?php } ?>
					</ul>
				</div>
				<div class="rounded-[30px]  min-w-[435px] max-w-[435px] border border-[#e3eeee] px-10 pt-24 pb-11 overflow-hidden a-lg:max-w-full a-lg:min-w-full ml:pt-6 ml:pb-4 ml:px-4 ml:rounded-xl">
					<div class="flex items-center justify-center gap-12 mb-20 ml:mb-3">
						<i class="icon-return-right text-[20px] text-[#d0e3e3]"></i>
						<div class="w-[72px] h-[72px] bg-[#eee] rounded-xl">
							<img src="http://asensteels.ivahid.com/wp-content/uploads/2023/10/podcast.png" class="object-cover wp-post-image">
						</div>
						<i class="icon-return-left text-[20px] text-[#4e6b6b]"></i>
					</div>
					<div class="box-audio-index archive relative mb-12 ml:mb-3">
						<div class="flex flex-col absolute -top-[3px] z-10">
							<span class='text-[12px] text-[#4e6b6b] font-bold'>پادکست شماره
								39</span>
							<span class='text-[16px] text-[#4e6b6b] font-bold line-clamp-1 ml:text-[14px]'>چگونه
								یه پادکستر
								حرفه ایی شویم
								...</span>
						</div>
						<audio class="player">
							<source src="https://dl.mokhtalefmusic.com/music/1400/07/22/Sijal%20-%20Seda%20%28Dynatonic%20Remix%29.mp3" type="audio/mp3">
						</audio>
					</div>
					<div class='text-[12px] text-[#4f7272] font-bold leading-[2.1] text-justify mb-12 ml:mb-3 ml:line-clamp-4 ml:leading-[1.8]'>
						لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است.
						چاپگرها و متون بلکه روزنامه
						و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز و کاربردهای
						متنوع با هدف بهبود ابزارهای
						کاربردی می باشد. کتابهای زیادی در شصت و سه درصد گذشته، حال و آینده شناخت فراوان جامعه و
						متخصصان را می طلبد تا با نرم
						افزارها شناخت بیشتری را برای طراحان رایانه ای علی الخصوص طراحان خلاقی و فرهنگ پیشرو در زبان
						فارسی ایجاد کرد. در این صورت
						می توان امید داشت .
					</div>
					<div class="flex items-center gap-7 mb-11 ml:mb-3">
						<a href="" class='text-[12px] text-[#233564] font-bold flex items-center gap-2'>
							<i class="icon-share text-[15px]"></i>
							اشتراک
						</a>
						<a href="" class='text-[12px] text-[#233564] font-bold flex items-center gap-2'>
							<i class="icon-save text-[15px]"></i>
							دانلود
						</a>
						<div class="leading-[1] mr-auto">
							<i class="icon-menu2 text-[18px] text-[#ff6600] pr-2"></i>
							<ins class="text-[40px] text-[#233564] font-bold no-underline avgRating">4</ins>
							<span class="text-[14px] text-[#b4bdd4] font-bold">/</span>
							<ins class="text-[16px] text-[#233564] font-bold no-underline">5</ins>
						</div>
					</div>
					<div>
						<span class="title-contact text-[13px] text-[#6e8d8d] flex mb-8 ml:mb-3">
							<span>چه امتیازی به این پست و محتوای آن میدهید</span>
						</span>
						<div class="grid grid-cols-3 gap-4 list-item-rating-podcast ml:gap-2">
							<span class='item text-[14px] text-[#3e6c6c] font-bold grow py-2 px-1 border border-[#e7f2f2] bg-[#f9fafa] rounded-[9px] text-center cursor-pointer'>
								عالی بود
							</span>
							<span class='item text-[14px] text-[#3e6c6c] font-bold grow py-2 px-1 border border-[#e7f2f2] bg-[#f9fafa] rounded-[9px] text-center cursor-pointer'>
								متوسط بود
							</span>
							<span class='item text-[14px] text-[#3e6c6c] font-bold grow py-2 px-1 border border-[#e7f2f2] bg-[#f9fafa] rounded-[9px] text-center cursor-pointer'>بد
								بود</span>
						</div>
					</div>
				</div>
			</div>
			<?= custom_pagination($list_posts) ?>
		<?php
			wp_reset_query();
			wp_reset_postdata();
		} else { ?>
			<?php print_msg("هیچ پادکستی یافت نشد", $type = 'success') ?>
		<?php } ?>
	</main>
</div>
<?php get_footer() ?>