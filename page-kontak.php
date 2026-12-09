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
	<div class="awm-container grid gap-12 py-14 lg:grid-cols-2 lg:gap-16 lg:py-24">
		<div>
			<h1 class="text-[44px] font-bold leading-[1.05] text-ink lg:text-[56px]"><?php esc_html_e( 'Hubungi', 'arena-wisata-theme' ); ?><br><?php esc_html_e( 'kami', 'arena-wisata-theme' ); ?></h1>
			<p class="mt-6 max-w-[560px] text-base leading-relaxed text-body"><?php esc_html_e( 'Kami siap membantu Anda. Jika Anda memiliki pertanyaan tentang layanan kami, membutuhkan bantuan, atau ingin memberikan masukan, tim kami siap membantu Anda.', 'arena-wisata-theme' ); ?></p>

			<div class="mt-10 flex flex-col gap-7">
				<div>
					<p class="text-sm text-muted"><?php esc_html_e( 'Email:', 'arena-wisata-theme' ); ?></p>
					<p class="mt-1">
						<a class="text-xl font-semibold text-ink underline-offset-4 hover:text-primary hover:underline [overflow-wrap:anywhere]" href="<?php echo esc_url( 'mailto:' . $awm_email ); ?>"><?php echo esc_html( $awm_email ); ?></a>
					</p>
				</div>

				<div>
					<p class="text-sm text-muted"><?php esc_html_e( 'Telepon:', 'arena-wisata-theme' ); ?></p>
					<p class="mt-1">
						<a class="text-xl font-semibold text-ink underline-offset-4 hover:text-primary hover:underline" href="<?php echo esc_url( $awm_tel ); ?>"><?php echo esc_html( $awm_telepon ); ?></a>
					</p>
					<p class="mt-1 text-sm text-muted"><?php esc_html_e( 'Kami membalas pesan pada jam kerja.', 'arena-wisata-theme' ); ?></p>
				</div>

				<div>
					<p class="text-sm text-muted"><?php esc_html_e( 'Alamat:', 'arena-wisata-theme' ); ?></p>
					<p class="mt-1 max-w-[480px] text-base leading-relaxed text-body"><?php echo esc_html( $awm_alamat ); ?></p>
					<p class="mt-2">
						<a class="text-sm font-semibold text-primary underline underline-offset-4" href="<?php echo esc_url( $awm_maps ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Lihat di Google Maps', 'arena-wisata-theme' ); ?></a>
					</p>
				</div>

				<p>
					<a class="group inline-flex min-h-[52px] items-center gap-3 rounded-full bg-ink py-2 pl-6 pr-2 text-[15px] font-semibold text-white transition-colors hover:bg-primary" href="<?php echo esc_url( $awm_tel ); ?>">
						<?php esc_html_e( 'Telepon Kami', 'arena-wisata-theme' ); ?>
						<span class="grid h-9 w-9 place-items-center rounded-full bg-white text-ink transition-colors group-hover:text-primary" aria-hidden="true"><?php echo awm_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
				</p>
			</div>
		</div>

		<div class="rounded-[28px] bg-white p-6 shadow-card lg:p-8">
			<form method="post" action="<?php echo esc_url( get_permalink() ); ?>" data-awm-form="kontak" novalidate>
				<input type="hidden" name="awm_form_id" value="kontak">
				<?php wp_nonce_field( 'awm_pendaftaran_form', 'awm_nonce' ); ?>
				<input type="hidden" name="form_type" value="kontak">

				<div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
					<label for="awm-kontak-website">Website</label>
					<input type="text" id="awm-kontak-website" name="awm_website" value="" tabindex="-1" autocomplete="off">
				</div>

				<div class="grid gap-5 sm:grid-cols-2">
					<?php
					get_template_part(
						'template-parts/form-field',
						null,
						array(
							'prefix'      => 'kontak',
							'name'        => 'nama_depan',
							'label'       => __( 'Nama Depan', 'arena-wisata-theme' ),
							'required'    => true,
							'autocomplete' => 'given-name',
							'placeholder' => __( 'Masukkan nama depan Anda', 'arena-wisata-theme' ),
						)
					);

					get_template_part(
						'template-parts/form-field',
						null,
						array(
							'prefix'      => 'kontak',
							'name'        => 'nama_belakang',
							'label'       => __( 'Nama Belakang', 'arena-wisata-theme' ),
							'required'    => true,
							'autocomplete' => 'family-name',
							'placeholder' => __( 'Masukkan nama belakang Anda', 'arena-wisata-theme' ),
						)
					);
					?>
				</div>

				<div class="mt-5">
					<?php
					get_template_part(
						'template-parts/form-field',
						null,
						array(
							'prefix'       => 'kontak',
							'name'         => 'email',
							'label'        => __( 'Email', 'arena-wisata-theme' ),
							'type'         => 'email',
							'required'     => true,
							'autocomplete' => 'email',
							'inputmode'    => 'email',
							'placeholder'  => __( 'Masukkan alamat email Anda', 'arena-wisata-theme' ),
						)
					);
					?>
				</div>

				<div class="mt-5">
					<?php
					get_template_part(
						'template-parts/form-field',
						null,
						array(
							'prefix'      => 'kontak',
							'name'        => 'pesan',
							'label'       => __( 'Ada yang bisa kami bantu?', 'arena-wisata-theme' ),
							'type'        => 'textarea',
							'required'    => true,
							'placeholder' => __( 'Tulis pesan Anda...', 'arena-wisata-theme' ),
							'rows'        => 5,
						)
					);
					?>
				</div>

				<div class="mt-6 flex justify-end">
					<button type="submit" data-awm-submit class="group inline-flex min-h-[52px] items-center gap-3 rounded-full bg-ink py-2 pl-6 pr-2 text-[15px] font-semibold text-white transition-colors hover:bg-primary">
						<?php esc_html_e( 'Kirim Pesan', 'arena-wisata-theme' ); ?>
						<span class="grid h-9 w-9 place-items-center rounded-full bg-white text-ink transition-colors group-hover:text-primary" aria-hidden="true"><?php echo awm_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</button>
				</div>

				<p class="sr-only" role="status" data-awm-status></p>
			</form>
		</div>
	</div>
</div>
<?php
get_footer();
