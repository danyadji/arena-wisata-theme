<?php
/**
 * Detail aktivitas.
 *
 * @package arena-wisata-theme
 */

get_header();
?>
<article class="awm-container max-w-[820px] py-12 lg:py-20">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>

		<p class="text-sm text-muted">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php if ( get_the_author() ) : ?>
				<span class="mx-2" aria-hidden="true">|</span>
				<?php
				printf(
					/* translators: %s nama penulis */
					esc_html__( 'oleh %s', 'arena-wisata-theme' ),
					esc_html( get_the_author() )
				);
				?>
			<?php endif; ?>
		</p>

		<h1 class="awm-h1 mt-3"><?php the_title(); ?></h1>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="mt-8 aspect-[16/9] overflow-hidden rounded-panel shadow-media">
				<?php the_post_thumbnail( 'large', array( 'class' => 'h-full w-full object-cover', 'alt' => '', 'fetchpriority' => 'high' ) ); ?>
			</div>
		<?php endif; ?>

		<div class="awm-prose mt-8">
			<?php the_content(); ?>
		</div>

		<p class="mt-10">
			<a class="text-sm font-semibold text-primary underline underline-offset-4" href="<?php echo esc_url( awm_aktivitas_url() ); ?>"><?php esc_html_e( 'Kembali ke semua aktivitas', 'arena-wisata-theme' ); ?></a>
		</p>
	<?php endwhile; ?>
</article>
<?php
get_footer();
