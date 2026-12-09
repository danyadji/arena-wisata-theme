<?php
/**
 * Halaman depan. Desain Beranda tidak tersedia, jadi halaman ini memakai
 * komponen yang sama dengan halaman lain dan menampilkan program terbaru.
 *
 * @package arena-wisata-theme
 */

get_header();
?>
<?php $awm_hero_beranda = awm_existing_image( 'assets/images/hero/hero1' ); ?>
<section class="relative isolate -mt-16 min-h-[560px] overflow-hidden lg:-mt-20 lg:min-h-[650px]">
	<img class="absolute inset-0 -z-20 h-full w-full object-cover" src="<?php echo esc_url( $awm_hero_beranda ? $awm_hero_beranda : awm_placeholder_image( 'hero' ) ); ?>" width="1600" height="900" alt="" fetchpriority="high" decoding="async">
	<div class="awm-hero-media absolute inset-0 -z-10" aria-hidden="true"></div>

	<div class="awm-container relative flex min-h-[560px] items-center pb-16 pt-28 lg:min-h-[650px] lg:pb-20 lg:pt-32">
		<div class="max-w-[820px]" data-aos="fade-up">
			<p class="awm-eyebrow text-white/85"><?php esc_html_e( 'Fresh Consultant, Yogyakarta', 'arena-wisata-theme' ); ?></p>
			<h1 class="awm-h1 mt-3 text-white">
				<?php esc_html_e( 'Pelatihan dan sertifikasi K3 untuk perusahaan dan perorangan', 'arena-wisata-theme' ); ?>
			</h1>
			<p class="awm-lead mt-5 max-w-[720px] text-white/85">
				<?php esc_html_e( 'PT Fresh Galang Mandiri menyelenggarakan pelatihan K3 dengan metode online dan tatap muka. Pilih program yang sesuai, lalu kirim pendaftaran lewat formulir.', 'arena-wisata-theme' ); ?>
			</p>
			<div class="mt-8 flex flex-wrap gap-3">
				<?php
				echo awm_button(
					array(
						'text' => __( 'Lihat Program Pelatihan', 'arena-wisata-theme' ),
						'url'  => awm_archive_url(),
					)
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

				$pendaftaran = awm_page_url( 'pendaftaran' );
				if ( $pendaftaran ) {
					echo awm_button(
						array(
							'text'    => __( 'Daftar Pelatihan', 'arena-wisata-theme' ),
							'url'     => $pendaftaran,
							'variant' => 'secondary',
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		</div>
	</div>
</section>

<?php
$latest = new WP_Query(
	array(
		'post_type'           => 'pelatihan',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	)
);
?>

<?php if ( $latest->have_posts() ) : ?>
	<section class="awm-section bg-white">
		<div class="awm-container">
			<div class="flex flex-wrap items-end justify-between gap-4">
				<h2 class="awm-h2"><?php esc_html_e( 'Program pelatihan terbaru', 'arena-wisata-theme' ); ?></h2>
				<a class="text-sm font-semibold text-primary underline underline-offset-4" href="<?php echo esc_url( awm_archive_url() ); ?>">
					<?php esc_html_e( 'Lihat semua pelatihan', 'arena-wisata-theme' ); ?>
				</a>
			</div>

			<div class="mt-10 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
				<?php
				$index = 0;
				while ( $latest->have_posts() ) :
					$latest->the_post();
					get_template_part(
						'template-parts/card-pelatihan',
						null,
						array(
							'post_id'   => get_the_ID(),
							'aos_delay' => min( $index * 60, 180 ),
						)
					);
					$index++;
				endwhile;
				?>
			</div>
		</div>
	</section>
	<?php wp_reset_postdata(); ?>
<?php endif; ?>

<?php if ( get_the_content() ) : ?>
	<section class="bg-surface-soft py-16 lg:py-24">
		<div class="awm-container">
			<div class="awm-prose max-w-[820px]">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
