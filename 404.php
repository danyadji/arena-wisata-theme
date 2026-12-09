<?php
/**
 * Halaman 404.
 *
 * @package arena-wisata-theme
 */

get_header();
?>
<div class="awm-container py-20 lg:py-32">
	<p class="awm-eyebrow text-primary">404</p>
	<h1 class="awm-h1 mt-3"><?php esc_html_e( 'Halaman tidak ditemukan', 'arena-wisata-theme' ); ?></h1>
	<p class="awm-lead mt-4 max-w-[640px]">
		<?php esc_html_e( 'Alamat ini tidak tersedia. Buka daftar pelatihan atau kembali ke beranda untuk melanjutkan.', 'arena-wisata-theme' ); ?>
	</p>
	<div class="mt-8 flex flex-wrap gap-3">
		<?php
		echo awm_button(
			array(
				'text' => __( 'Lihat Program Pelatihan', 'arena-wisata-theme' ),
				'url'  => awm_archive_url(),
			)
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		echo awm_button(
			array(
				'text'    => __( 'Kembali ke Beranda', 'arena-wisata-theme' ),
				'url'     => home_url( '/' ),
				'variant' => 'secondary',
			)
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</div>
</div>
<?php
get_footer();
