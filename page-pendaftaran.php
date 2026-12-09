<?php
/**
 * Pendaftaran bertahap (Design1.3).
 *
 * @package arena-wisata-theme
 */

get_header();
?>
<section class="bg-surface pb-24 pt-10 lg:pb-[130px] lg:pt-28">
	<div class="awm-container">
		<div class="grid overflow-hidden rounded-panel bg-white shadow-card lg:grid-cols-[377px_minmax(0,1fr)]">
			<div class="awm-panel-gradient relative overflow-hidden px-6 py-8 text-white lg:min-h-[560px] lg:px-8 lg:py-10">
				<svg class="pointer-events-none absolute -right-24 top-20 h-[320px] w-[320px] text-white/15" viewBox="0 0 320 320" fill="none" aria-hidden="true">
					<circle cx="160" cy="160" r="159" stroke="currentColor"/>
					<circle cx="160" cy="160" r="112" stroke="currentColor"/>
				</svg>

				<h1 class="relative max-w-[280px] text-[28px] font-semibold leading-9 text-white lg:text-[32px] lg:leading-10">
					<?php esc_html_e( 'Pendaftaran Pelatihan', 'arena-wisata-theme' ); ?>
				</h1>
				<p class="relative mt-4 max-w-[280px] text-lg leading-7 text-white/85">
					<?php esc_html_e( 'Lengkapi data secara bertahap. Tim kami akan menghubungi Anda untuk konfirmasi jadwal.', 'arena-wisata-theme' ); ?>
				</p>

				<img class="absolute bottom-0 right-0 hidden w-[290px] max-w-none lg:block" src="<?php echo esc_url( awm_placeholder_image( 'worker' ) ); ?>" width="580" height="580" alt="" loading="lazy" decoding="async">
			</div>

			<div class="p-6 lg:p-8">
				<h2 class="text-[26px] font-semibold leading-9 text-ink lg:text-[28px]">
					<?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'arena-wisata-theme' ); ?>
				</h2>

				<div class="mt-6">
					<div class="grid grid-cols-3 gap-4" data-awm-progress aria-hidden="true">
						<span class="awm-step-dot" data-active="true"></span>
						<span class="awm-step-dot" data-active="false"></span>
						<span class="awm-step-dot" data-active="false"></span>
					</div>
					<div class="mt-3 flex items-center justify-between gap-4 text-sm text-muted">
						<p><?php echo wp_kses( sprintf( __( 'Langkah <span data-awm-step-count>%d</span> dari 3', 'arena-wisata-theme' ), 1 ), array( 'span' => array( 'data-awm-step-count' => true ) ) ); ?></p>
						<p data-awm-step-name><?php esc_html_e( 'Kebutuhan Pelatihan', 'arena-wisata-theme' ); ?></p>
					</div>
				</div>

				<noscript>
					<p class="mt-5 rounded-box border border-line-strong bg-surface-soft p-4 text-sm text-body">
						<?php esc_html_e( 'Pendaftaran bertahap memerlukan JavaScript. Aktifkan JavaScript, atau hubungi kami di', 'arena-wisata-theme' ); ?>
						<a class="font-semibold text-primary underline" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', awm_option( 'awm_phone' ) ) ); ?>"><?php echo esc_html( awm_option( 'awm_phone' ) ); ?></a>.
					</p>
				</noscript>

				<form class="mt-6" method="post" action="<?php echo esc_url( get_permalink() ); ?>" data-awm-form="bertahap" data-awm-steps="3" novalidate>
					<input type="hidden" name="awm_form_id" value="bertahap">
					<?php wp_nonce_field( 'awm_pendaftaran_form', 'awm_nonce' ); ?>
					<input type="hidden" name="form_type" value="bertahap">

					<div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
						<label for="awm-bertahap-website">Website</label>
						<input type="text" id="awm-bertahap-website" name="awm_website" value="" tabindex="-1" autocomplete="off">
					</div>

					<div class="awm-step-panel" data-awm-step="0">
						<h3 class="text-lg font-semibold text-primary"><?php esc_html_e( 'Informasi Pelatihan', 'arena-wisata-theme' ); ?></h3>
						<div class="mt-3 h-px w-full bg-line"></div>

						<div class="mt-5 grid gap-5 sm:grid-cols-2">
							<?php
							get_template_part(
								'template-parts/form-field',
								null,
								array(
									'prefix'      => 'bertahap',
									'name'        => 'judul',
									'label'       => __( 'Judul Pelatihan', 'arena-wisata-theme' ),
									'required'    => true,
									'placeholder' => __( 'Masukkan judul pelatihan', 'arena-wisata-theme' ),
								)
							);

							get_template_part(
								'template-parts/form-field',
								null,
								array(
									'prefix'      => 'bertahap',
									'name'        => 'jumlah',
									'label'       => __( 'Jumlah Peserta', 'arena-wisata-theme' ),
									'type'        => 'number',
									'required'    => true,
									'inputmode'   => 'numeric',
									'placeholder' => __( 'Contoh : 10 Peserta', 'arena-wisata-theme' ),
								)
							);
							?>
							<div class="sm:col-span-2">
								<?php
								get_template_part(
									'template-parts/form-field',
									null,
									array(
										'prefix'       => 'bertahap',
										'name'         => 'perusahaan',
										'label'        => __( 'Nama Perusahaan', 'arena-wisata-theme' ),
										'required'     => true,
										'autocomplete' => 'organization',
										'placeholder'  => __( 'Masukkan nama perusahaan', 'arena-wisata-theme' ),
									)
								);
								?>
							</div>
						</div>

						<div class="mt-10 flex justify-end">
							<?php
							echo awm_button(
								array(
									'tag'    => 'button',
									'type'   => 'button',
									'text'   => __( 'Selanjutnya', 'arena-wisata-theme' ),
									'icon'   => 'arrow-right',
									'attrs'  => array( 'data-awm-next' => '' ),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
					</div>

					<div class="awm-step-panel" data-awm-step="1" hidden>
						<h3 class="text-lg font-semibold text-primary"><?php esc_html_e( 'Data Kontak', 'arena-wisata-theme' ); ?></h3>
						<div class="mt-3 h-px w-full bg-line"></div>

						<div class="mt-5 grid gap-5 sm:grid-cols-2">
							<?php
							get_template_part(
								'template-parts/form-field',
								null,
								array(
									'prefix'       => 'bertahap',
									'name'         => 'nama',
									'label'        => __( 'Nama Lengkap', 'arena-wisata-theme' ),
									'required'     => true,
									'autocomplete' => 'name',
									'placeholder'  => __( 'Masukkan nama lengkap Anda', 'arena-wisata-theme' ),
								)
							);

							get_template_part(
								'template-parts/form-field',
								null,
								array(
									'prefix'       => 'bertahap',
									'name'         => 'jabatan',
									'label'        => __( 'Jabatan', 'arena-wisata-theme' ),
									'autocomplete' => 'organization-title',
									'placeholder'  => __( 'Contoh: Manajer K3', 'arena-wisata-theme' ),
								)
							);

							get_template_part(
								'template-parts/form-field',
								null,
								array(
									'prefix'       => 'bertahap',
									'name'         => 'email',
									'label'        => __( 'Email', 'arena-wisata-theme' ),
									'type'         => 'email',
									'required'     => true,
									'autocomplete' => 'email',
									'inputmode'    => 'email',
									'placeholder'  => __( 'nama@perusahaan.com', 'arena-wisata-theme' ),
								)
							);

							get_template_part(
								'template-parts/form-field',
								null,
								array(
									'prefix'       => 'bertahap',
									'name'         => 'hp',
									'label'        => __( 'No HP', 'arena-wisata-theme' ),
									'type'         => 'tel',
									'required'     => true,
									'autocomplete' => 'tel',
									'inputmode'    => 'tel',
									'placeholder'  => __( 'contoh: 0812 3456 7890', 'arena-wisata-theme' ),
								)
							);
							?>
						</div>

						<div class="mt-10 flex items-center justify-between gap-3">
							<?php
							echo awm_button(
								array(
									'tag'     => 'button',
									'type'    => 'button',
									'text'    => __( 'Kembali', 'arena-wisata-theme' ),
									'variant' => 'secondary',
									'attrs'   => array( 'data-awm-back' => '' ),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

							echo awm_button(
								array(
									'tag'   => 'button',
									'type'  => 'button',
									'text'  => __( 'Selanjutnya', 'arena-wisata-theme' ),
									'icon'  => 'arrow-right',
									'attrs' => array( 'data-awm-next' => '' ),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
					</div>

					<div class="awm-step-panel" data-awm-step="2" hidden>
						<h3 class="text-lg font-semibold text-primary"><?php esc_html_e( 'Konfirmasi Pendaftaran', 'arena-wisata-theme' ); ?></h3>
						<div class="mt-3 h-px w-full bg-line"></div>

						<dl class="mt-5 grid gap-3 rounded-box bg-surface-soft p-5 text-sm">
							<div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-line pb-3">
								<dt class="text-muted"><?php esc_html_e( 'Judul pelatihan', 'arena-wisata-theme' ); ?></dt>
								<dd class="font-medium text-ink" data-awm-summary="judul"></dd>
							</div>
							<div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-line pb-3">
								<dt class="text-muted"><?php esc_html_e( 'Jumlah peserta', 'arena-wisata-theme' ); ?></dt>
								<dd class="font-medium text-ink" data-awm-summary="jumlah"></dd>
							</div>
							<div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-line pb-3">
								<dt class="text-muted"><?php esc_html_e( 'Perusahaan', 'arena-wisata-theme' ); ?></dt>
								<dd class="font-medium text-ink" data-awm-summary="perusahaan"></dd>
							</div>
							<div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-line pb-3">
								<dt class="text-muted"><?php esc_html_e( 'Nama lengkap', 'arena-wisata-theme' ); ?></dt>
								<dd class="font-medium text-ink" data-awm-summary="nama"></dd>
							</div>
							<div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-line pb-3">
								<dt class="text-muted"><?php esc_html_e( 'Jabatan', 'arena-wisata-theme' ); ?></dt>
								<dd class="font-medium text-ink" data-awm-summary="jabatan"></dd>
							</div>
							<div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-line pb-3">
								<dt class="text-muted"><?php esc_html_e( 'Email', 'arena-wisata-theme' ); ?></dt>
								<dd class="font-medium text-ink" data-awm-summary="email"></dd>
							</div>
							<div class="flex flex-wrap items-baseline justify-between gap-2">
								<dt class="text-muted"><?php esc_html_e( 'No HP', 'arena-wisata-theme' ); ?></dt>
								<dd class="font-medium text-ink" data-awm-summary="hp"></dd>
							</div>
						</dl>

						<div class="mt-5">
							<?php
							get_template_part(
								'template-parts/form-field',
								null,
								array(
									'prefix'      => 'bertahap',
									'name'        => 'catatan',
									'label'       => __( 'Catatan (opsional)', 'arena-wisata-theme' ),
									'type'        => 'textarea',
									'rows'        => 4,
									'placeholder' => __( 'Tambahkan kebutuhan khusus atau pertanyaan', 'arena-wisata-theme' ),
								)
							);
							?>
						</div>

						<div class="mt-10 flex items-center justify-between gap-3">
							<?php
							echo awm_button(
								array(
									'tag'     => 'button',
									'type'    => 'button',
									'text'    => __( 'Kembali', 'arena-wisata-theme' ),
									'variant' => 'secondary',
									'attrs'   => array( 'data-awm-back' => '' ),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

							echo awm_button(
								array(
									'tag'   => 'button',
									'type'  => 'submit',
									'text'  => __( 'Kirim Pendaftaran', 'arena-wisata-theme' ),
									'attrs' => array( 'data-awm-submit' => '' ),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
					</div>

					<p class="sr-only" role="status" data-awm-status></p>
				</form>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
