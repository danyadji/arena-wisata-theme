<?php
/**
 * Kartu pelatihan.
 *
 * @package arena-wisata-theme
 *
 * @var array<string, mixed> $args
 */

$post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();

if ( ! $post_id ) {
	return;
}

$metode = awm_meta( '_awm_metode', $post_id );
$badge  = $metode;

if ( false !== strpos( $metode, 'Tatap Muka' ) ) {
	$badge = __( 'Offline', 'arena-wisata-theme' );
}

list( $kategori, $kota ) = awm_meta_pair( $post_id );
$tanggal = awm_meta( '_awm_tanggal', $post_id );
$aos     = isset( $args['aos_delay'] ) ? (int) $args['aos_delay'] : null;
$thumb   = get_the_post_thumbnail(
	$post_id,
	'awm-card',
	array(
		'class'    => 'h-full w-full object-cover',
		'alt'      => '',
		'loading'  => 'lazy',
		'decoding' => 'async',
	)
);
?>
<a class="awm-card group flex h-full items-stretch gap-4 p-3 transition-transform duration-200 hover:-translate-y-1 hover:shadow-media focus-visible:-translate-y-1" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"<?php echo null !== $aos ? ' data-aos="fade-up" data-aos-delay="' . esc_attr( (string) $aos ) . '"' : ''; ?>>
	<span class="relative block h-[100px] w-[100px] shrink-0 overflow-hidden rounded-box bg-surface-accent">
		<?php if ( $thumb ) : ?>
			<?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php else : ?>
			<img class="h-full w-full object-cover" src="<?php echo esc_url( awm_placeholder_image( 'card' ) ); ?>" width="200" height="200" alt="" loading="lazy" decoding="async">
		<?php endif; ?>
		<?php if ( $badge ) : ?>
			<span class="absolute left-2 top-2 inline-flex items-center rounded-full bg-primary px-2.5 py-1 text-[11px] font-medium leading-none text-white">
				<?php echo esc_html( $badge ); ?>
			</span>
		<?php endif; ?>
		<span class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-white to-transparent" aria-hidden="true"></span>
	</span>

	<span class="flex min-w-0 flex-1 flex-col justify-center py-1">
		<span class="line-clamp-2 text-[18px] font-medium leading-6 text-ink transition-colors group-hover:text-primary">
			<?php echo esc_html( get_the_title( $post_id ) ); ?>
		</span>

		<?php if ( $kategori || $kota ) : ?>
			<span class="mt-1 flex flex-wrap items-center gap-2 text-sm text-muted">
				<?php if ( $kategori ) : ?>
					<span><?php echo esc_html( $kategori ); ?></span>
				<?php endif; ?>
				<?php if ( $kategori && $kota ) : ?>
					<span aria-hidden="true" class="text-line-strong">|</span>
				<?php endif; ?>
				<?php if ( $kota ) : ?>
					<span><?php echo esc_html( $kota ); ?></span>
				<?php endif; ?>
			</span>
		<?php endif; ?>

		<?php if ( $tanggal ) : ?>
			<span class="mt-1 flex items-center gap-1.5 text-sm text-muted">
				<span class="text-primary" aria-hidden="true"><?php echo awm_icon( 'calendar', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span><?php echo esc_html( $tanggal ); ?></span>
			</span>
		<?php endif; ?>
	</span>
</a>
