<?php
/**
 * Judul section.
 *
 * @package arena-wisata-theme
 *
 * @var array<string, mixed> $args
 */

$title = isset( $args['title'] ) ? $args['title'] : '';
$id    = isset( $args['id'] ) ? $args['id'] : '';
$class = isset( $args['class'] ) ? $args['class'] : '';

if ( '' === $title ) {
	return;
}
?>
<h2<?php echo $id ? ' id="' . esc_attr( $id ) . '"' : ''; ?> class="awm-h2 <?php echo esc_attr( $class ); ?>">
	<?php echo esc_html( $title ); ?>
</h2>
