<?php
/**
 * Halaman biasa.
 *
 * @package arena-wisata-theme
 */

get_header();
?>
<div class="bg-surface">
	<div class="awm-container py-14 lg:py-24">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article class="mx-auto max-w-[820px]">
				<h1 class="awm-h1"><?php the_title(); ?></h1>
				<div class="awm-prose mt-6">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</div>
<?php
get_footer();
