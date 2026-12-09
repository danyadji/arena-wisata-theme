<?php
/**
 * Kotak daftar ceklis.
 *
 * @package arena-wisata-theme
 *
 * @var array<string, mixed> $args
 */

$items = isset( $args['items'] ) ? (array) $args['items'] : array();

if ( ! $items ) {
	return;
}
?>
<ul class="awm-checklist">
	<?php foreach ( $items as $item ) : ?>
		<?php
		$label = is_array( $item ) ? ( $item['label'] ?? '' ) : $item;
		$jp    = is_array( $item ) ? ( $item['jp'] ?? '' ) : '';
		?>
		<li class="awm-checklist__row">
			<span class="awm-checklist__icon" aria-hidden="true">
				<?php echo awm_icon( 'check-circle', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</span>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $jp ) : ?>
				<span class="awm-checklist__jp"><?php echo esc_html( $jp ); ?></span>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
