<?php
get_header();
?>
<main id="main" class="site-main">
	<div class="container">
		<article>
			<div class="title-part inner-title text-center">
				<h1 class="title-heading"><?php echo get_the_title(); ?></h1>
			</div>
			<div>
				<?php the_content(); ?>
			</div>
		</article>
	</div>
</main>
<?php
get_footer();
?>