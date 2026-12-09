<?php
/**
 * Arsip artikel.
 *
 * @package arena-wisata-theme
 */

get_header();
?>
<div class="awm-container py-14 lg:py-24">
	<h1 class="awm-h1"><?php esc_html_e( 'Artikel', 'arena-wisata-theme' ); ?></h1>
	<p class="awm-lead mt-4 max-w-2xl"><?php esc_html_e( 'Tulisan seputar pelatihan, penerapan K3, dan pengembangan kompetensi kerja.', 'arena-wisata-theme' ); ?></p>

	<?php if ( have_posts() ) : ?>
		<div class="mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article class="awm-card flex flex-col overflow-hidden rounded-panel">
					<a class="block aspect-[4/3] shrink-0 overflow-hidden bg-surface-accent" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large', array( 'class' => 'h-full w-full object-cover', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
						<?php else : ?>
							<img class="h-full w-full object-cover" src="<?php echo esc_url( awm_placeholder_image( 'card' ) ); ?>" width="800" height="600" alt="" loading="lazy" decoding="async">
						<?php endif; ?>
					</a>
					<div class="flex flex-1 flex-col p-6">
						<p class="text-sm text-muted">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						</p>
						<h2 class="mt-2 text-xl font-bold leading-snug">
							<a class="text-ink transition-colors hover:text-primary" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<div class="awm-prose mt-3 line-clamp-3 text-sm text-body"><?php the_excerpt(); ?></div>
						<p class="mt-auto pt-4">
							<a class="text-sm font-semibold text-primary underline underline-offset-4" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Baca selengkapnya', 'arena-wisata-theme' ); ?></a>
						</p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
	<?php else : ?>
		<p class="awm-lead mt-10"><?php esc_html_e( 'Belum ada artikel yang diterbitkan. Silakan kembali lagi nanti.', 'arena-wisata-theme' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
