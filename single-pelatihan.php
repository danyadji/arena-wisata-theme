<?php
/**
 * Detail pelatihan (Design1.1).
 *
 * @package arena-wisata-theme
 */

get_header();

while ( have_posts() ) :
	the_post();

	$post_id     = get_the_ID();
	$tanggal     = awm_meta( '_awm_tanggal', $post_id );
	$metode      = awm_meta( '_awm_metode', $post_id );
	$lokasi      = awm_meta( '_awm_lokasi', $post_id );
	$sertifikat  = awm_meta( '_awm_sertifikat', $post_id );
	$modules     = awm_modules( $post_id );
	$persyaratan = awm_meta_lines( '_awm_persyaratan', $post_id );
	$fasilitas   = awm_meta_lines( '_awm_fasilitas', $post_id );
	$methods     = awm_meta_lines( '_awm_metode_pelatihan', $post_id );
	$jadwal      = awm_jadwal( $post_id );
	$has_content = '' !== trim( wp_strip_all_tags( get_the_content() ) );

	$tabs = array();
	if ( $has_content ) {
		$tabs['overview'] = __( 'Overview', 'arena-wisata-theme' );
	}
	if ( $modules ) {
		$tabs['kurikulum'] = __( 'Kurikulum', 'arena-wisata-theme' );
	}
	if ( $persyaratan ) {
		$tabs['persyaratan'] = __( 'Persyaratan', 'arena-wisata-theme' );
	}
	if ( $fasilitas ) {
		$tabs['fasilitas'] = __( 'Fasilitas', 'arena-wisata-theme' );
	}
	if ( $methods ) {
		$tabs['method'] = __( 'Training Method', 'arena-wisata-theme' );
	}
	if ( $jadwal ) {
		$tabs['jadwal'] = __( 'Jadwal', 'arena-wisata-theme' );
	}

	$hero_image = get_the_post_thumbnail(
		$post_id,
		'large',
		array(
			'class'         => 'h-full w-full object-cover',
			'alt'           => '',
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'decoding'      => 'async',
		)
	);
	?>

	<article>
		<div class="awm-container pb-8 pt-10 lg:pb-8 lg:pt-28">
			<div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-[46px]">
				<div class="lg:col-span-7">
					<h1 class="awm-h1 max-w-[720px]"><?php the_title(); ?></h1>

					<?php if ( $sertifikat ) : ?>
						<div class="mt-6 flex items-start gap-3 rounded-small bg-badge-bg px-4 py-3 text-sm font-medium text-primary">
							<span class="mt-0.5" aria-hidden="true"><?php echo awm_icon( 'check-circle', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span><?php echo esc_html( $sertifikat ); ?></span>
						</div>
					<?php endif; ?>

					<div class="mt-8">
						<?php
						echo awm_button(
							array(
								'text' => __( 'Daftar Pelatihan Sekarang', 'arena-wisata-theme' ),
								'url'  => '#form-pendaftaran',
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
					</div>
				</div>

				<div class="lg:col-span-5">
					<div class="aspect-[495/360] overflow-hidden rounded-panel shadow-media">
						<?php if ( $hero_image ) : ?>
							<?php echo $hero_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<img class="h-full w-full object-cover" src="<?php echo esc_url( awm_placeholder_image( 'detail' ) ); ?>" width="990" height="720" alt="" loading="eager" fetchpriority="high" decoding="async">
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<div class="border-y border-line bg-surface-band">
			<div class="awm-container">
				<div class="grid divide-y divide-line sm:grid-cols-3 sm:divide-x sm:divide-y-0">
					<?php if ( $tanggal ) : ?>
						<div class="awm-info-item">
							<?php echo awm_icon( 'calendar', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $tanggal ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( $metode ) : ?>
						<div class="awm-info-item">
							<?php echo awm_icon( 'screen', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $metode ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( $lokasi ) : ?>
						<div class="awm-info-item">
							<?php echo awm_icon( 'pin', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $lokasi ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<?php if ( $tabs ) : ?>
			<div class="sticky top-16 z-30 border-b border-line bg-white lg:top-20">
				<div class="awm-container">
					<nav class="flex gap-7 overflow-x-auto" aria-label="<?php esc_attr_e( 'Bagian pelatihan', 'arena-wisata-theme' ); ?>" data-awm-tabs>
						<?php $first = true; ?>
						<?php foreach ( $tabs as $id => $label ) : ?>
							<a class="awm-tab" href="#<?php echo esc_attr( $id ); ?>" data-tab-target="<?php echo esc_attr( $id ); ?>"<?php echo $first ? ' aria-current="true"' : ''; ?>>
								<?php echo esc_html( $label ); ?>
							</a>
							<?php $first = false; ?>
						<?php endforeach; ?>
					</nav>
				</div>
			</div>
		<?php endif; ?>

		<div class="awm-container pb-16 pt-14 lg:pb-24 lg:pt-16">
			<div class="grid gap-10 lg:grid-cols-12 lg:gap-[30px]">
				<div class="min-w-0 space-y-12 lg:col-span-8 lg:space-y-14">
					<?php if ( $has_content ) : ?>
						<section id="overview" class="scroll-mt-[150px]">
							<?php get_template_part( 'template-parts/section-title', null, array( 'title' => __( 'Tentang Pelatihan', 'arena-wisata-theme' ) ) ); ?>
							<div class="awm-prose mt-6"><?php the_content(); ?></div>
						</section>
					<?php endif; ?>

					<?php if ( $modules ) : ?>
						<section id="kurikulum" class="scroll-mt-[150px]">
							<?php get_template_part( 'template-parts/section-title', null, array( 'title' => __( 'Modul yang Dipelajari', 'arena-wisata-theme' ) ) ); ?>
							<div class="mt-6">
								<?php foreach ( $modules as $index => $group ) : ?>
									<?php $panel_id = 'modul-' . ( $index + 1 ); ?>
									<div class="awm-accordion">
										<button class="awm-accordion__trigger" type="button" aria-expanded="true" aria-controls="<?php echo esc_attr( $panel_id ); ?>" data-awm-accordion<?php echo 0 === $index ? ' data-default-open="true"' : ''; ?>>
											<span><?php echo esc_html( $group['title'] ); ?></span>
											<span class="awm-accordion__chevron" aria-hidden="true"><?php echo awm_icon( 'chevron-down', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										</button>
										<div class="awm-accordion__panel" id="<?php echo esc_attr( $panel_id ); ?>" data-awm-panel>
											<div class="awm-accordion__inner">
												<div class="awm-accordion__content">
													<?php get_template_part( 'template-parts/checklist', null, array( 'items' => $group['items'] ) ); ?>
												</div>
											</div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( $persyaratan ) : ?>
						<section id="persyaratan" class="scroll-mt-[150px]">
							<?php get_template_part( 'template-parts/section-title', null, array( 'title' => __( 'Persyaratan Peserta', 'arena-wisata-theme' ) ) ); ?>
							<div class="mt-6">
								<?php get_template_part( 'template-parts/checklist', null, array( 'items' => $persyaratan ) ); ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( $fasilitas ) : ?>
						<section id="fasilitas" class="scroll-mt-[150px]">
							<?php get_template_part( 'template-parts/section-title', null, array( 'title' => __( 'Fasilitas', 'arena-wisata-theme' ) ) ); ?>
							<div class="mt-6">
								<?php get_template_part( 'template-parts/checklist', null, array( 'items' => $fasilitas ) ); ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( $methods ) : ?>
						<section id="method" class="scroll-mt-[150px]">
							<?php get_template_part( 'template-parts/section-title', null, array( 'title' => __( 'Training Method', 'arena-wisata-theme' ) ) ); ?>
							<div class="mt-6">
								<?php get_template_part( 'template-parts/checklist', null, array( 'items' => $methods ) ); ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( $jadwal ) : ?>
						<section id="jadwal" class="scroll-mt-[150px]">
							<?php get_template_part( 'template-parts/section-title', null, array( 'title' => __( 'Jadwal Pelatihan Tersedia', 'arena-wisata-theme' ) ) ); ?>
							<div class="awm-scroll-x mt-6">
								<table class="awm-table min-w-[600px]">
									<thead>
										<tr>
											<th scope="col"><?php esc_html_e( 'Tanggal', 'arena-wisata-theme' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Tempat', 'arena-wisata-theme' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Kota', 'arena-wisata-theme' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $jadwal as $row ) : ?>
											<tr>
												<td><?php echo esc_html( $row['tanggal'] ); ?></td>
												<td><?php echo esc_html( $row['tempat'] ); ?></td>
												<td><?php echo esc_html( $row['kota'] ); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</section>
					<?php endif; ?>
				</div>

				<aside class="lg:col-span-4 lg:sticky lg:top-40 lg:self-start">
					<div id="form-pendaftaran" class="scroll-mt-[150px] rounded-card border border-line-strong bg-white p-6 lg:p-[30px]">
						<h2 class="text-xl font-semibold text-primary"><?php esc_html_e( 'Informasi Pelatihan', 'arena-wisata-theme' ); ?></h2>
						<div class="mt-3 h-px w-full bg-line"></div>
						<div class="mt-6">
							<?php get_template_part( 'template-parts/form-pendaftaran', null, array( 'judul' => get_the_title() ) ); ?>
						</div>
					</div>
				</aside>
			</div>
		</div>
	</article>

	<?php
	$jenis_terms = wp_get_post_terms( $post_id, 'jenis_pelatihan', array( 'fields' => 'ids' ) );
	$jenis_terms = is_wp_error( $jenis_terms ) ? array() : $jenis_terms;

	$related_args = array(
		'post_type'           => 'pelatihan',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	if ( $jenis_terms ) {
		$related_args['tax_query'] = array(
			array(
				'taxonomy' => 'jenis_pelatihan',
				'field'    => 'term_id',
				'terms'    => $jenis_terms,
			),
		);
	}

	$related = new WP_Query( $related_args );
	?>

	<?php if ( $related->have_posts() ) : ?>
		<section class="bg-surface-soft py-16 lg:py-28">
			<div class="awm-container">
				<h2 class="awm-h2" data-aos="fade-up"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'arena-wisata-theme' ); ?></h2>
				<div class="mt-10 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
					<?php
					$index = 0;
					while ( $related->have_posts() ) :
						$related->the_post();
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

	<?php
endwhile;

get_footer();
