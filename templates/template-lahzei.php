<?php
/* template name: اخبار لحظه ای  */
get_header();
?>
<?php
$get_list_updated_today = get_list_updated_date_range('', 20, 1);
?>
<div class="container 2xl m-auto pt-10 a-md:pt-6">
	<div class="flex items-center gap-7 pb-10 ml:pb-1 ml:flex-col ml:items-start ml:gap-3">
		<div>
			<nav aria-label="breadcrumbs" class="rank-math-breadcrumb">
				<?= custom_display_breadcrumb() ?>
			</nav>
			<div class="flex items-center gap-8">
				<span class='text-[29px] text-[#233564] font-bold ml:text-[24px]'><?php the_title() ?></span>
			</div>
		</div>
		<div class="flex items-center gap-9 mr-auto ml:gap-2 ml:m-0 tab:flex-col tab:items-start">
			<span class='text-[14px] text-[#6c8c8c] font-bold'>نمایش بر اساس</span>
			<ul class="flex items-center gap-2 list-fillter-lahzei">
				<li class="cursor-pointer flex items-center gap-7 rounded-[20px] px-6 py-4 border border-[#e5f1f1] text-[14px] text-[#6c8c8c]  ml:gap-3 ml:px-3 active">
					همه
					<span class="flex items-center gap-[2px]">
						<i class="icon-arrow-top text-[10px] text-[#15a970]"></i>
						<i class="icon-arrow-btn1 text-[10px] text-[#f23248]"></i>
					</span>
				</li>
				<li data-status="increase" class="cursor-pointer flex items-center gap-7 rounded-[20px] px-6 py-4 border border-[#e5f1f1] text-[14px] text-[#6c8c8c]  ml:gap-3 ml:px-3">
					افزایش قیمت
					<i class="icon-arrow-top text-[10px] text-[#15a970]"></i>
				</li>
				<li data-status="decrease" class="cursor-pointer flex items-center gap-7 rounded-[20px] px-6 py-4 border border-[#e5f1f1] text-[14px] text-[#6c8c8c] ml:gap-3 ml:px-3">
					کاهش قیمت
					<i class="icon-arrow-btn1 text-[10px] text-[#f23248]"></i>
				</li>
			</ul>
		</div>
	</div>
</div>

<main class="container 2xl m-auto py-12 a-md:py-8 a-md:pt-6 box-list-lahzei">
	<?php if (isset($get_list_updated_today) && !empty($get_list_updated_today)) {
		$prev_time = date('Y.m.d', strtotime($get_list_updated_today[0]->created_at));
	?>
		<ul class="list-item-lahzei flex flex-col gap-5 mb-12 tab:mb-3 tab:gap-3">
			<li class="li-title-time-lahzei" data-time="<?= @$get_list_updated_today[0]->created_at ?>">
				<span class="title-time-lahzei flex mb-6 leading-[1] tab:mb-3">
					<div class="inline-flex items-center gap-[6px] text-[#a2bdbd] bg-[#f1f8f8] z-20 relative px-3 py-[6px]">
						<span class="text-[17px] ml:text-[15px]"><?= @get_persian_post_date('d', $get_list_updated_today[0]->created_at) ?></span>
						<span class="text-[14px] ml:text-[14px]"><?= @get_persian_post_date('F', $get_list_updated_today[0]->created_at) ?></span>
						<span class="text-[15px] ml:text-[14px]"><?= @get_persian_post_date('Y', $get_list_updated_today[0]->created_at) ?></span>
					</div>
				</span>
			</li>
			<?php foreach ($get_list_updated_today as $key => $item) {
			?>
				<?php
				include THEME_PATH . "/template-parts/cards/card-lahzei.php";
				?>
			<?php } ?>
		</ul>
		<span class='see-more inline-flex cursor-pointer text-[14px] text-[#ffffff] font-bold bg-[#92a6a6] rounded-[20px] py-5 px-9 show-more-lahzei tab:py-4'>
			مشاهده بیشتر
		</span>
	<?php } else { ?>
		<?php print_msg('هیچ محصولی اپدیت نشده است', 'success') ?>
	<?php } ?>
</main>
<?php get_footer(); ?>