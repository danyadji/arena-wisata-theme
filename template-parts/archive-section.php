<?php
/**
 * Satu section grid di halaman arsip, dipakai dua kali.
 *
 * @package arena-wisata-theme
 *
 * @var array<string, mixed> $args
 */

$query     = isset( $args['query'] ) ? $args['query'] : null;
$title     = isset( $args['title'] ) ? $args['title'] : '';
$variant   = isset( $args['variant'] ) ? $args['variant'] : 'light';
$param     = isset( $args['param'] ) ? $args['param'] : 'hal_sert';
$current   = isset( $args['current'] ) ? (int) $args['current'] : 1;
$section   = isset( $args['id'] ) ? $args['id'] : '';
$empty     = isset( $args['empty'] ) ? $args['empty'] : __( 'Tidak ada pelatihan yang cocok dengan filter ini. Hapus filter atau coba kata kunci lain.', 'arena-wisata-theme' );

if ( ! $query instanceof WP_Query ) {
	return;
}
?>
<section id="<?php echo esc_attr( $section ); ?>" class="relative overflow-hidden py-16 lg:py-28 <?php echo 'blue' === $variant ? 'bg-surface-blue' : 'bg-white'; ?>">
	<?php if ( 'blue' === $variant ) : ?>
		<svg class="pointer-events-none absolute -bottom-28 -right-28 h-[420px] w-[420px] text-[#d3ddef]" viewBox="0 0 400 400" fill="none" aria-hidden="true">
			<circle cx="200" cy="200" r="199" stroke="currentColor"/>
			<circle cx="200" cy="200" r="142" stroke="currentColor"/>
		</svg>
	<?php endif; ?>

	<div class="awm-container relative">
		<h2 class="awm-h2" data-aos="fade-up"><?php echo esc_html( $title ); ?></h2>

		<?php if ( $query->have_posts() ) : ?>
			<div class="mt-10 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
				<?php
				$index = 0;
				while ( $query->have_posts() ) :
					$query->the_post();
					get_template_part(
						'template-parts/card-pelatihan',
						null,
						array(
							'post_id'    => get_the_ID(),
							'aos_delay'  => min( $index * 60, 240 ),
						)
					);
					$index++;
				endwhile;
				?>
			</div>

			<?php
			get_template_part(
				'template-parts/pagination',
				null,
				array(
					'total'   => (int) $query->max_num_pages,
					'current' => $current,
					'param'   => $param,
					'label'   => sprintf( __( 'Navigasi halaman %s', 'arena-wisata-theme' ), $title ),
				)
			);
			?>
		<?php else : ?>
			<div class="mt-10 rounded-card border border-line-strong bg-white p-8 text-center">
				<p class="text-base text-ink"><?php echo esc_html( $empty ); ?></p>
				<div class="mt-5 flex justify-center">
					<?php
					echo awm_button(
						array(
							'text'    => __( 'Hapus semua filter', 'arena-wisata-theme' ),
							'url'     => awm_archive_url(),
							'variant' => 'secondary',
							'size'    => 'sm',
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</div>
		<?php endif; ?>

		<?php wp_reset_postdata(); ?>
	</div>
</section>
