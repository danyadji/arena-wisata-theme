<?php
/**
 * Chip filter dengan daftar tautan di dalam popover.
 *
 * @package arena-wisata-theme
 *
 * @var array<string, mixed> $args
 */

$label   = isset( $args['label'] ) ? $args['label'] : '';
$current = isset( $args['current'] ) ? $args['current'] : '';
$options = isset( $args['options'] ) ? (array) $args['options'] : array();

if ( ! $options ) {
	return;
}

$summary = $label;

if ( '' !== $current ) {
	foreach ( $options as $option ) {
		if ( isset( $option['value'] ) && (string) $option['value'] === (string) $current ) {
			$summary = $option['label'];
			break;
		}
	}
}
?>
<details class="awm-chip" data-active="<?php echo '' !== $current ? 'true' : 'false'; ?>">
	<summary>
		<span><?php echo esc_html( $summary ); ?></span>
		<?php echo awm_icon( 'chevron-down', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</summary>

	<div class="awm-chip__menu">
		<?php foreach ( $options as $option ) : ?>
			<a
				class="awm-chip__link"
				href="<?php echo esc_url( $option['url'] ); ?>"
				<?php echo ! empty( $option['active'] ) ? 'aria-current="true"' : ''; ?>
			>
				<?php echo esc_html( $option['label'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
</details>
