<?php
/**
 * Footer situs.
 *
 * @package arena-wisata-theme
 */

$awm_footer_links = array(
	array( 'label' => __( 'Beranda', 'arena-wisata-theme' ), 'url' => home_url( '/' ) ),
	array( 'label' => __( 'Tentang Kami', 'arena-wisata-theme' ), 'url' => awm_page_url( 'tentang-kami' ) ),
	array( 'label' => __( 'Kontak', 'arena-wisata-theme' ), 'url' => awm_page_url( 'kontak' ) ),
	array( 'label' => __( 'Artikel', 'arena-wisata-theme' ), 'url' => awm_page_url( 'artikel' ) ),
	array( 'label' => __( 'Aktivitas', 'arena-wisata-theme' ), 'url' => awm_page_url( 'aktivitas' ) ),
);

$awm_socials = awm_social_links();
$awm_phone   = awm_option( 'awm_phone' );
$awm_email   = awm_option( 'awm_email' );
?>
</main>

<footer class="awm-dark bg-navy pb-10 pt-16 text-white lg:pt-20">
	<div class="awm-container">
		<div class="grid gap-12 lg:grid-cols-12 lg:gap-10">
			<div class="lg:col-span-6">
				<a class="flex items-center gap-3 text-white" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="awm-wordmark__mark" aria-hidden="true">FC</span>
					<span class="leading-tight">
						<span class="block text-[15px] font-bold">Fresh Consultant</span>
						<span class="block text-[11px] font-medium opacity-80">PT Fresh Galang Mandiri</span>
					</span>
				</a>

				<p class="mt-6 text-base font-bold uppercase tracking-wide">PT FRESH GALANG MANDIRI</p>

				<div class="my-5 h-px w-full bg-white/20"></div>

				<p class="max-w-xl text-sm leading-relaxed text-white/80">
					<?php echo esc_html( awm_option( 'awm_address' ) ); ?>
				</p>

				<div class="my-5 h-px w-full bg-white/20"></div>

				<div class="flex flex-wrap gap-8">
					<div>
						<p class="mb-3 text-sm font-medium text-white/70"><?php esc_html_e( 'Terdaftar di', 'arena-wisata-theme' ); ?></p>
						<span class="awm-cert-logo" title="<?php esc_attr_e( 'Logo ALPK3 Indonesia belum tersedia, teks ini menjadi placeholder.', 'arena-wisata-theme' ); ?>">ALPK3 Indonesia</span>
					</div>
					<div>
						<p class="mb-3 text-sm font-medium text-white/70"><?php esc_html_e( 'Tersertifikasi', 'arena-wisata-theme' ); ?></p>
						<div class="flex items-center gap-2">
							<span class="grid h-12 w-12 place-items-center rounded-full border border-white/40 text-[11px] font-bold text-white" title="<?php esc_attr_e( 'Logo ISO belum tersedia, teks ini menjadi placeholder.', 'arena-wisata-theme' ); ?>">ISO</span>
							<span class="grid h-12 w-12 place-items-center rounded-full border border-white/40 text-[11px] font-bold text-white" title="<?php esc_attr_e( 'Logo ISO belum tersedia, teks ini menjadi placeholder.', 'arena-wisata-theme' ); ?>">ISO</span>
						</div>
					</div>
				</div>
			</div>

			<div class="grid gap-10 sm:grid-cols-2 lg:col-span-6">
				<div>
					<h2 class="text-lg font-semibold text-footer-heading"><?php esc_html_e( 'Navigasi', 'arena-wisata-theme' ); ?></h2>
					<nav class="mt-4" aria-label="<?php esc_attr_e( 'Menu footer', 'arena-wisata-theme' ); ?>">
						<ul class="flex flex-col gap-1">
							<?php foreach ( $awm_footer_links as $link ) : ?>
								<?php if ( ! $link['url'] ) : ?>
									<?php continue; ?>
								<?php endif; ?>
								<li>
									<a class="awm-footer-link" href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				</div>

				<div>
					<h2 class="text-lg font-semibold text-footer-heading"><?php esc_html_e( 'Butuh bantuan?', 'arena-wisata-theme' ); ?></h2>
					<ul class="mt-4 flex flex-col gap-4">
						<li>
							<a class="flex items-start gap-3" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $awm_phone ) ); ?>">
								<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-primary text-white" aria-hidden="true">
									<?php echo awm_icon( 'phone', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="text-sm leading-snug text-white/80">
									<?php esc_html_e( 'Kontak', 'arena-wisata-theme' ); ?><br>
									<span class="font-medium text-white"><?php echo esc_html( $awm_phone ); ?></span>
								</span>
							</a>
						</li>
						<li>
							<a class="flex items-start gap-3" href="<?php echo esc_url( 'mailto:' . $awm_email ); ?>">
								<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-primary text-white" aria-hidden="true">
									<?php echo awm_icon( 'mail', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="text-sm leading-snug text-white/80">
									<?php esc_html_e( 'Email', 'arena-wisata-theme' ); ?><br>
									<span class="font-medium text-white break-all"><?php echo esc_html( $awm_email ); ?></span>
								</span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>

		<div class="mt-12 flex flex-col gap-6 border-t border-white/15 pt-8 sm:flex-row sm:items-center sm:justify-between">
			<p class="text-sm text-white/70">
				<?php esc_html_e( 'Copyright 2026. PT FRESH GALANG MANDIRI', 'arena-wisata-theme' ); ?>
			</p>

			<?php if ( $awm_socials ) : ?>
				<ul class="flex items-center gap-4">
					<?php foreach ( $awm_socials as $social ) : ?>
						<li>
							<a class="awm-social" href="<?php echo esc_url( $social['url'] ); ?>" aria-label="<?php echo esc_attr( $social['label'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo awm_icon( $social['name'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
