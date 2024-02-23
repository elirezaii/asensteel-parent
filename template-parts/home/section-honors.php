<?php
$title = get_sub_field("title");
$list = get_sub_field("list");
?>
<?php if (isset($list) && !empty($list)) { ?>
	<section class="section-base section-honors">
		<?php if (isset($title) && !empty($title)) { ?>
			<span class='text-[21px] text-[#233564] font-bold flex mb-12 a-md:mb-5 a-md:text-[18px]'>
				<?= @esc_attr($title) ?>
			</span>
		<?php } ?>
		<div class="swiper SwiperHonors">
			<div class="swiper-wrapper">
				<?php foreach ($list as $key => $item) { ?>
					<div class="swiper-slide w-max">
						<div class="w-[230px] flex flex-col items-center">
							<div class="w-full h-[300px] bg-[#f5f8f8] rounded-[20px] flex items-center justify-center p-4 mb-7 a-md:mb-3">
								<?= @wp_get_attachment_image($item['pic'], 'full', false, ['class' => 'mix-blend-darken']) ?>
							</div>
							<?php if (isset($item['title']) && !empty($item['title'])) { ?>
								<span class='text-[14px] text-[#233564] font-bold'>
									<?= @esc_attr($item['title']) ?>
								</span>
							<?php } ?>
							<?php if (isset($item['year']) && !empty($item['year'])) { ?>
								<span class='text-[20px] text-[#233564] font-bold leading-[1.2]'><?= @esc_attr($item['year']) ?></span>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</section>
<?php } ?>