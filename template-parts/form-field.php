<?php
/**
 * Satu kolom form dengan label dan pesan error.
 *
 * @package arena-wisata-theme
 *
 * @var array<string, mixed> $args
 */

$args = wp_parse_args(
	$args,
	array(
		'name'         => '',
		'label'        => '',
		'type'         => 'text',
		'required'     => false,
		'value'        => '',
		'placeholder'  => '',
		'autocomplete' => '',
		'readonly'     => false,
		'rows'         => 4,
		'help'         => '',
		'prefix'       => 'awm',
		'inputmode'    => '',
	)
);

if ( '' === $args['name'] ) {
	return;
}

$id       = 'awm-' . sanitize_html_class( $args['prefix'] ) . '-' . sanitize_html_class( $args['name'] );
$error_id = $id . '-error';
$help_id  = $id . '-help';
$described = $error_id . ( $args['help'] ? ' ' . $help_id : '' );
?>
<div class="awm-field" data-field="<?php echo esc_attr( $args['name'] ); ?>">
	<label class="awm-label" for="<?php echo esc_attr( $id ); ?>">
		<?php echo esc_html( $args['label'] ); ?>
		<?php if ( $args['required'] ) : ?>
			<span class="awm-req" aria-hidden="true">*</span>
			<span class="sr-only"><?php esc_html_e( 'wajib diisi', 'arena-wisata-theme' ); ?></span>
		<?php endif; ?>
	</label>

	<?php if ( 'textarea' === $args['type'] ) : ?>
		<textarea
			class="awm-input"
			id="<?php echo esc_attr( $id ); ?>"
			name="<?php echo esc_attr( $args['name'] ); ?>"
			rows="<?php echo esc_attr( (string) $args['rows'] ); ?>"
			placeholder="<?php echo esc_attr( $args['placeholder'] ); ?>"
			aria-describedby="<?php echo esc_attr( $described ); ?>"
			<?php echo $args['required'] ? 'required aria-required="true"' : ''; ?>
		><?php echo esc_textarea( $args['value'] ); ?></textarea>
	<?php else : ?>
		<input
			class="awm-input"
			type="<?php echo esc_attr( $args['type'] ); ?>"
			id="<?php echo esc_attr( $id ); ?>"
			name="<?php echo esc_attr( $args['name'] ); ?>"
			value="<?php echo esc_attr( $args['value'] ); ?>"
			placeholder="<?php echo esc_attr( $args['placeholder'] ); ?>"
			<?php echo $args['autocomplete'] ? 'autocomplete="' . esc_attr( $args['autocomplete'] ) . '"' : ''; ?>
			<?php echo $args['inputmode'] ? 'inputmode="' . esc_attr( $args['inputmode'] ) . '"' : ''; ?>
			<?php echo 'number' === $args['type'] ? 'min="1" step="1"' : ''; ?>
			<?php echo $args['readonly'] ? 'readonly aria-readonly="true"' : ''; ?>
			aria-describedby="<?php echo esc_attr( $described ); ?>"
			<?php echo $args['required'] ? 'required aria-required="true"' : ''; ?>
		>
	<?php endif; ?>

	<?php if ( $args['help'] ) : ?>
		<p class="mt-1 text-[13px] text-muted" id="<?php echo esc_attr( $help_id ); ?>"><?php echo esc_html( $args['help'] ); ?></p>
	<?php endif; ?>

	<p class="awm-field-error" id="<?php echo esc_attr( $error_id ); ?>" data-error-for="<?php echo esc_attr( $args['name'] ); ?>"></p>
</div>
