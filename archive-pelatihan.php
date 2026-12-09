<?php
/**
 * Arsip pelatihan (Design1.2).
 *
 * @package arena-wisata-theme
 */

$filters    = awm_archive_filters();
$paged_sert = isset( $_GET['hal_sert'] ) ? max( 1, absint( wp_unslash( $_GET['hal_sert'] ) ) ) : 1;
$paged_non  = isset( $_GET['hal_non'] ) ? max( 1, absint( wp_unslash( $_GET['hal_non'] ) ) ) : 1;

$show_sert = empty( $filters['jenis'] ) || 'sertifikasi' === $filters['jenis'];
$show_non  = empty( $filters['jenis'] ) || 'non-sertifikasi' === $filters['jenis'];

$sert_query = $show_sert ? awm_archive_query( 'sertifikasi', $filters, $paged_sert ) : null;
$non_query  = $show_non ? awm_archive_query( 'non-sertifikasi', $filters, $paged_non ) : null;

$kategori_terms = get_terms(
	array(
		'taxonomy'   => 'kategori_pelatihan',
		'hide_empty' => true,
	)
);
$kategori_terms = is_wp_error( $kategori_terms ) ? array() : $kategori_terms;

$kategori_options = array(
	array(
		'label'  => __( 'Semua kategori', 'arena-wisata-theme' ),
		'value'  => '',
		'url'    => awm_archive_url_with( array( 'kategori' => '' ) ),
		'active' => empty( $filters['kategori'] ),
	),
);
foreach ( $kategori_terms as $term ) {
	$kategori_options[] = array(
		'label'  => $term->name,
		'value'  => $term->slug,
		'url'    => awm_archive_url_with( array( 'kategori' => $term->slug ) ),
		'active' => isset( $filters['kategori'] ) && $filters['kategori'] === $term->slug,
	);
}

$metode_options = array(
	array(
		'label'  => __( 'Semua metode', 'arena-wisata-theme' ),
		'value'  => '',
		'url'    => awm_archive_url_with( array( 'metode' => '' ) ),
		'active' => empty( $filters['metode'] ),
	),
	array(
		'label'  => __( 'Online', 'arena-wisata-theme' ),
		'value'  => 'Online',
		'url'    => awm_archive_url_with( array( 'metode' => 'Online' ) ),
		'active' => isset( $filters['metode'] ) && 'Online' === $filters['metode'],
	),
	array(
		'label'  => __( 'Tatap Muka (Offline)', 'arena-wisata-theme' ),
		'value'  => 'Tatap Muka (Offline)',
		'url'    => awm_archive_url_with( array( 'metode' => 'Tatap Muka (Offline)' ) ),
		'active' => isset( $filters['metode'] ) && 'Tatap Muka (Offline)' === $filters['metode'],
	),
);

$sertifikasi_options = array(
	array(
		'label'  => __( 'Semua jenis', 'arena-wisata-theme' ),
		'value'  => '',
		'url'    => awm_archive_url_with( array( 'jenis' => '' ) ),
		'active' => empty( $filters['jenis'] ),
	),
	array(
		'label'  => __( 'Sertifikasi', 'arena-wisata-theme' ),
		'value'  => 'sertifikasi',
		'url'    => awm_archive_url_with( array( 'jenis' => 'sertifikasi' ) ),
		'active' => isset( $filters['jenis'] ) && 'sertifikasi' === $filters['jenis'],
	),
	array(
		'label'  => __( 'Non Sertifikasi', 'arena-wisata-theme' ),
		'value'  => 'non-sertifikasi',
		'url'    => awm_archive_url_with( array( 'jenis' => 'non-sertifikasi' ) ),
		'active' => isset( $filters['jenis'] ) && 'non-sertifikasi' === $filters['jenis'],
	),
);

$lokasi_options = array(
	array(
		'label'  => __( 'Semua lokasi', 'arena-wisata-theme' ),
		'value'  => '',
		'url'    => awm_archive_url_with( array( 'lokasi' => '' ) ),
		'active' => empty( $filters['lokasi'] ),
	),
);
foreach ( awm_lokasi_options() as $lokasi ) {
	$lokasi_options[] = array(
		'label'  => $lokasi,
		'value'  => $lokasi,
		'url'    => awm_archive_url_with( array( 'lokasi' => $lokasi ) ),
		'active' => isset( $filters['lokasi'] ) && $filters['lokasi'] === $lokasi,
	);
}

$urutkan_url = static function ( $value ) {
	return awm_archive_url_with( array( 'urutkan' => 'terbaru' === $value ? '' : $value ) );
};

$urutkan_options = array(
	array(
		'label'  => __( 'Terbaru', 'arena-wisata-theme' ),
		'value'  => 'terbaru',
		'url'    => $urutkan_url( 'terbaru' ),
		'active' => ! isset( $filters['urutkan'] ) || 'terbaru' === $filters['urutkan'],
	),
	array(
		'label'  => __( 'Terlama', 'arena-wisata-theme' ),
		'value'  => 'terlama',
		'url'    => $urutkan_url( 'terlama' ),
		'active' => isset( $filters['urutkan'] ) && 'terlama' === $filters['urutkan'],
	),
	array(
		'label'  => __( 'Judul A-Z', 'arena-wisata-theme' ),
		'value'  => 'judul',
		'url'    => $urutkan_url( 'judul' ),
		'active' => isset( $filters['urutkan'] ) && 'judul' === $filters['urutkan'],
	),
);

$active_filters = $filters;
unset( $active_filters['urutkan'], $active_filters['s'] );
$has_active     = (bool) $active_filters || ! empty( $filters['s'] );

get_header();
?>
<section class="relative isolate -mt-16 min-h-[560px] overflow-hidden lg:-mt-20 lg:min-h-[650px]">
	<img class="absolute inset-0 -z-20 h-full w-full object-cover" src="<?php echo esc_url( awm_placeholder_image( 'hero' ) ); ?>" width="1600" height="1200" alt="" fetchpriority="high" decoding="async">
	<div class="awm-hero-media absolute inset-0 -z-10" aria-hidden="true"></div>

	<div class="awm-container flex min-h-[560px] items-center pb-16 pt-28 lg:min-h-[650px] lg:pb-20 lg:pt-32">
		<div class="max-w-[620px] border-l-[8px] border-primary pl-6 lg:pl-8" data-aos="fade-up">
			<p class="awm-eyebrow text-white/90"><?php esc_html_e( 'Program Pelatihan', 'arena-wisata-theme' ); ?></p>
			<h1 class="awm-h1 mt-4 max-w-[560px] text-white">
				<?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'arena-wisata-theme' ); ?>
			</h1>
		</div>
	</div>
</section>

<section class="bg-white pt-14 lg:pt-24">
	<div class="awm-container">
		<form class="flex flex-col gap-3 sm:flex-row" role="search" method="get" action="<?php echo esc_url( awm_archive_url() ); ?>">
			<div class="relative flex-1">
				<span class="pointer-events-none absolute left-5 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true">
					<?php echo awm_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</span>
				<label class="sr-only" for="awm-search"><?php esc_html_e( 'Cari pelatihan', 'arena-wisata-theme' ); ?></label>
				<input class="awm-input pl-12" id="awm-search" type="search" name="s" value="<?php echo esc_attr( $filters['s'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'arena-wisata-theme' ); ?>">
			</div>

			<?php foreach ( $active_filters as $key => $value ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>">
			<?php endforeach; ?>
			<?php if ( ! empty( $filters['urutkan'] ) && 'terbaru' !== $filters['urutkan'] ) : ?>
				<input type="hidden" name="urutkan" value="<?php echo esc_attr( $filters['urutkan'] ); ?>">
			<?php endif; ?>

			<?php
			echo awm_button(
				array(
					'tag'   => 'button',
					'type'  => 'submit',
					'text'  => __( 'Cari Pelatihan', 'arena-wisata-theme' ),
					'class' => 'shrink-0',
				)
			); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</form>

		<div class="awm-chipbar mt-4">
			<?php
			get_template_part( 'template-parts/filter-chip', null, array( 'label' => __( 'Kategori', 'arena-wisata-theme' ), 'current' => $filters['kategori'] ?? '', 'options' => $kategori_options ) );
			get_template_part( 'template-parts/filter-chip', null, array( 'label' => __( 'Metode', 'arena-wisata-theme' ), 'current' => $filters['metode'] ?? '', 'options' => $metode_options ) );
			get_template_part( 'template-parts/filter-chip', null, array( 'label' => __( 'Sertifikasi', 'arena-wisata-theme' ), 'current' => $filters['jenis'] ?? '', 'options' => $sertifikasi_options ) );
			get_template_part( 'template-parts/filter-chip', null, array( 'label' => __( 'Lokasi', 'arena-wisata-theme' ), 'current' => $filters['lokasi'] ?? '', 'options' => $lokasi_options ) );
			get_template_part( 'template-parts/filter-chip', null, array( 'label' => __( 'Urutkan', 'arena-wisata-theme' ), 'current' => isset( $filters['urutkan'] ) && 'terbaru' !== $filters['urutkan'] ? $filters['urutkan'] : '', 'options' => $urutkan_options ) );
			?>
		</div>

		<?php if ( $has_active ) : ?>
			<p class="mt-6 text-sm text-muted">
				<?php esc_html_e( 'Filter sedang diterapkan pada daftar pelatihan.', 'arena-wisata-theme' ); ?>
				<a class="font-semibold text-primary underline underline-offset-4" href="<?php echo esc_url( awm_archive_url() ); ?>">
					<?php esc_html_e( 'Hapus semua filter', 'arena-wisata-theme' ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</section>

<?php if ( $sert_query ) : ?>
	<?php
	get_template_part(
		'template-parts/archive-section',
		null,
		array(
			'query'   => $sert_query,
			'title'   => __( 'Sertifikasi', 'arena-wisata-theme' ),
			'variant' => 'light',
			'param'   => 'hal_sert',
			'current' => $paged_sert,
			'id'      => 'program-sertifikasi',
		)
	);
	?>
<?php endif; ?>

<?php if ( $non_query ) : ?>
	<?php
	get_template_part(
		'template-parts/archive-section',
		null,
		array(
			'query'   => $non_query,
			'title'   => __( 'Non Sertifikasi', 'arena-wisata-theme' ),
			'variant' => 'blue',
			'param'   => 'hal_non',
			'current' => $paged_non,
			'id'      => 'program-non-sertifikasi',
		)
	);
	?>
<?php endif; ?>

<?php
get_footer();
