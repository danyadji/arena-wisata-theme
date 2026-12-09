<?php
/**
 * Form pendaftaran di kolom samping halaman detail.
 *
 * @package arena-wisata-theme
 *
 * @var array<string, mixed> $args
 */

$judul = isset( $args['judul'] ) ? $args['judul'] : get_the_title();
?>
<form class="flex flex-col gap-5" method="post" action="<?php echo esc_url( get_permalink() ); ?>" data-awm-form="samping" novalidate>
	<input type="hidden" name="awm_form_id" value="samping">
	<?php wp_nonce_field( 'awm_pendaftaran_form', 'awm_nonce' ); ?>
	<input type="hidden" name="form_type" value="samping">

	<div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
		<label for="awm-samping-website">Website</label>
		<input type="text" id="awm-samping-website" name="awm_website" value="" tabindex="-1" autocomplete="off">
	</div>

	<?php
	get_template_part(
		'template-parts/form-field',
		null,
		array(
			'prefix'       => 'samping',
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
			'prefix'       => 'samping',
			'name'         => 'perusahaan',
			'label'        => __( 'Nama Perusahaan', 'arena-wisata-theme' ),
			'required'     => true,
			'autocomplete' => 'organization',
			'placeholder'  => __( 'Masukkan nama perusahaan', 'arena-wisata-theme' ),
		)
	);

	get_template_part(
		'template-parts/form-field',
		null,
		array(
			'prefix'       => 'samping',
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
			'prefix'       => 'samping',
			'name'         => 'hp',
			'label'        => __( 'No HP', 'arena-wisata-theme' ),
			'type'         => 'tel',
			'required'     => true,
			'autocomplete' => 'tel',
			'inputmode'    => 'tel',
			'placeholder'  => __( 'contoh: 0812 3456 7890', 'arena-wisata-theme' ),
		)
	);

	get_template_part(
		'template-parts/form-field',
		null,
		array(
			'prefix'   => 'samping',
			'name'     => 'judul',
			'label'    => __( 'Judul Pelatihan', 'arena-wisata-theme' ),
			'required' => true,
			'value'    => $judul,
			'readonly' => true,
		)
	);

	get_template_part(
		'template-parts/form-field',
		null,
		array(
			'prefix'      => 'samping',
			'name'        => 'pesan',
			'label'       => __( 'Pesan', 'arena-wisata-theme' ),
			'type'        => 'textarea',
			'required'    => true,
			'placeholder' => __( 'Tulis pertanyaan atau kebutuhan Anda', 'arena-wisata-theme' ),
			'rows'        => 4,
		)
	);
	?>

	<?php
	echo awm_button(
		array(
			'tag'   => 'button',
			'type'  => 'submit',
			'text'  => __( 'Daftar Pelatihan Sekarang', 'arena-wisata-theme' ),
			'full'  => true,
			'attrs' => array( 'data-awm-submit' => '' ),
		)
	); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>

	<p class="sr-only" role="status" data-awm-status></p>
</form>
