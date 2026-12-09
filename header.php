<?php
/**
 * Header situs.
 *
 * @package arena-wisata-theme
 */

$awm_overlay = awm_header_is_overlay();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-primary focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white" href="#main-content">
	<?php esc_html_e( 'Langsung ke konten', 'arena-wisata-theme' ); ?>
</a>

<header id="site-header" class="awm-header relative sticky top-0 z-40 <?php echo $awm_overlay ? 'awm-header-overlay' : ''; ?>">
	<div class="awm-container flex h-16 items-center justify-between gap-4 lg:h-20">
		<?php
		$awm_logo_gelap = awm_logo_url( 'gelap' );
		$awm_logo_putih = awm_logo_url( 'putih' );
		?>
		<a class="awm-wordmark flex items-center gap-3" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php esc_attr_e( 'Fresh Consultant, beranda', 'arena-wisata-theme' ); ?>">
			<?php if ( $awm_logo_gelap && $awm_logo_putih ) : ?>
				<img class="awm-logo awm-logo--gelap" src="<?php echo esc_url( $awm_logo_gelap ); ?>" width="708" height="360" alt="" decoding="async">
				<img class="awm-logo awm-logo--putih" src="<?php echo esc_url( $awm_logo_putih ); ?>" width="708" height="360" alt="" aria-hidden="true" decoding="async">
			<?php else : ?>
				<span class="awm-wordmark__mark" aria-hidden="true">FC</span>
				<span class="whitespace-nowrap leading-tight">
					<span class="block text-[15px] font-bold">Fresh Consultant</span>
					<span class="block text-[11px] font-medium opacity-70">PT Fresh Galang Mandiri</span>
				</span>
			<?php endif; ?>
		</a>

		<nav class="hidden lg:block" aria-label="<?php esc_attr_e( 'Menu utama', 'arena-wisata-theme' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'flex items-center gap-5 xl:gap-10',
					'fallback_cb'    => 'awm_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="flex items-center gap-2 sm:gap-3">
			<a class="awm-header-action grid h-10 w-10 place-items-center rounded-full border transition-colors" href="<?php echo esc_url( awm_archive_url() ); ?>" aria-label="<?php esc_attr_e( 'Cari pelatihan', 'arena-wisata-theme' ); ?>">
				<?php echo awm_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>

			<?php
			echo awm_button(
				array(
					'text'    => __( 'Hubungi Kami', 'arena-wisata-theme' ),
					'url'     => awm_contact_url(),
					'size'    => 'sm',
					'class'   => 'hidden md:inline-flex',
				)
			); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>

		<details class="awm-mobile-menu lg:hidden">
			<summary class="awm-menu-toggle flex h-11 min-w-11 items-center justify-center gap-2 rounded-full border px-3 text-sm font-semibold" aria-label="<?php esc_attr_e( 'Buka menu', 'arena-wisata-theme' ); ?>">
				<?php echo awm_icon( 'menu', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="hidden min-[390px]:inline"><?php esc_html_e( 'Menu', 'arena-wisata-theme' ); ?></span>
			</summary>

			<div class="awm-mobile-panel absolute inset-x-0 top-full border-t border-line bg-white p-5 shadow-card">
				<div class="awm-container">
					<nav aria-label="<?php esc_attr_e( 'Menu utama seluler', 'arena-wisata-theme' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => 'flex flex-col gap-1',
								'fallback_cb'    => 'awm_menu_fallback',
								'depth'          => 2,
							)
						);
						?>
					</nav>

					<div class="mt-4 flex flex-col gap-3 border-t border-line pt-4">
						<?php
						echo awm_button(
							array(
								'text'  => __( 'Hubungi Kami', 'arena-wisata-theme' ),
								'url'   => awm_contact_url(),
								'size'  => 'sm',
								'full'  => true,
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
						<a class="awm-nav-link" href="<?php echo esc_url( awm_archive_url() ); ?>">
							<?php esc_html_e( 'Cari pelatihan', 'arena-wisata-theme' ); ?>
						</a>
					</div>
				</div>
			</div>
		</details>
	</div>
</header>

<?php awm_print_notice(); ?>

<main id="main-content">
