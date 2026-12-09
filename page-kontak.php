<?php
/**
 * Halaman kontak.
 *
 * @package arena-wisata-theme
 */

get_header();

$awm_alamat  = awm_option( 'awm_address' );
$awm_telepon = awm_option( 'awm_phone' );
$awm_email   = awm_option( 'awm_email' );
$awm_tel     = 'tel:' . preg_replace( '/[^0-9+]/', '', $awm_telepon );
$awm_maps    = 'https://www.google.com/maps/search/?api=1&query=' . urlencode( $awm_alamat );
?>
<div class="bg-surface">
	<div class="awm-container py-14 lg:py-24">
		<div class="max-w-[820px]">
			<h1 class="awm-h1"><?php echo esc_html( get_the_title() ); ?></h1>
			<p class="awm-lead mt-4 max-w-[720px]"><?php esc_html_e( 'Kami siap membantu kebutuhan pelatihan dan sertifikasi K3 perusahaan Anda. Hubungi kami lewat telepon atau email, atau kunjungi kantor kami di Yogyakarta.', 'arena-wisata-theme' ); ?></p>
		</div>

		<div class="mt-10 grid gap-6 md:grid-cols-3">
			<section class="awm-card p-6">
				<span class="grid h-11 w-11 place-items-center rounded-full bg-primary text-white" aria-hidden="true"><?php echo awm_icon( 'pin', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 class="mt-4 text-lg font-semibold text-ink"><?php esc_html_e( 'Alamat Kantor', 'arena-wisata-theme' ); ?></h2>
				<p class="mt-2 text-sm leading-relaxed text-body"><?php echo esc_html( $awm_alamat ); ?></p>
				<p class="mt-4">
					<a class="text-sm font-semibold text-primary underline underline-offset-4" href="<?php echo esc_url( $awm_maps ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Lihat di Google Maps', 'arena-wisata-theme' ); ?></a>
				</p>
			</section>

			<section class="awm-card p-6">
				<span class="grid h-11 w-11 place-items-center rounded-full bg-primary text-white" aria-hidden="true"><?php echo awm_icon( 'phone', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 class="mt-4 text-lg font-semibold text-ink"><?php esc_html_e( 'Telepon', 'arena-wisata-theme' ); ?></h2>
				<p class="mt-2 text-sm leading-relaxed text-body">
					<a class="font-medium text-ink underline-offset-4 hover:text-primary hover:underline" href="<?php echo esc_url( $awm_tel ); ?>"><?php echo esc_html( $awm_telepon ); ?></a>
				</p>
				<p class="mt-4 text-sm text-muted"><?php esc_html_e( 'Klik nomor untuk langsung menelepon kami.', 'arena-wisata-theme' ); ?></p>
			</section>

			<section class="awm-card p-6">
				<span class="grid h-11 w-11 place-items-center rounded-full bg-primary text-white" aria-hidden="true"><?php echo awm_icon( 'mail', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 class="mt-4 text-lg font-semibold text-ink"><?php esc_html_e( 'Email', 'arena-wisata-theme' ); ?></h2>
				<p class="mt-2 text-sm leading-relaxed text-body">
					<a class="font-medium text-ink underline-offset-4 [overflow-wrap:anywhere] hover:text-primary hover:underline" href="<?php echo esc_url( 'mailto:' . $awm_email ); ?>"><?php echo esc_html( $awm_email ); ?></a>
				</p>
				<p class="mt-4 text-sm text-muted"><?php esc_html_e( 'Kami membalas pesan pada jam kerja.', 'arena-wisata-theme' ); ?></p>
			</section>
		</div>

		<section class="awm-panel-gradient mt-10 overflow-hidden rounded-panel px-6 py-10 text-white lg:px-10">
			<div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
				<div class="max-w-xl">
					<h2 class="text-2xl font-semibold text-white"><?php esc_html_e( 'Butuh informasi pelatihan?', 'arena-wisata-theme' ); ?></h2>
					<p class="mt-2 text-white/85"><?php esc_html_e( 'Tim kami akan membantu memilih program yang sesuai dengan kebutuhan perusahaan Anda.', 'arena-wisata-theme' ); ?></p>
				</div>
				<div class="flex flex-wrap gap-3">
					<?php
					echo awm_button(
						array(
							'text'    => __( 'Telepon Sekarang', 'arena-wisata-theme' ),
							'url'     => $awm_tel,
							'variant' => 'secondary',
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

					echo awm_button(
						array(
							'text'    => __( 'Kirim Email', 'arena-wisata-theme' ),
							'url'     => 'mailto:' . $awm_email,
							'variant' => 'secondary',
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</div>
		</section>
	</div>
</div>
<?php
get_footer();
