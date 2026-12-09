<?php
/**
 * Daftar tulisan.
 *
 * @package arena-wisata-theme
 */

get_header();
?>
<div class="awm-container py-14 lg:py-24">
	<?php if ( have_posts() ) : ?>
		<h1 class="awm-h1">
			<?php
			if ( is_search() ) {
				printf( esc_html__( 'Hasil pencarian: %s', 'arena-wisata-theme' ), esc_html( get_search_query() ) );
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				esc_html_e( 'Artikel', 'arena-wisata-theme' );
			}
			?>
		</h1>

		<div class="mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article class="awm-card p-6">
					<p class="text-sm text-muted">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</p>
					<h2 class="mt-2 text-xl font-semibold">
						<a class="text-ink hover:text-primary" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>
					<div class="awm-prose mt-3 text-sm"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1 class="awm-h1"><?php esc_html_e( 'Belum ada tulisan', 'arena-wisata-theme' ); ?></h1>
		<p class="awm-lead mt-4"><?php esc_html_e( 'Halaman ini belum memiliki artikel. Silakan kembali lagi nanti.', 'arena-wisata-theme' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
