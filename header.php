<?php
/**
 * Site header.
 *
 * @package Atelier_Stays
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' ) ) : ?>
<?php else : ?>
<header class="as-header">
	<div class="as-shell as-header__inner">
		<div class="as-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="as-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="as-brand__mark" aria-hidden="true">A</span>
					<span>
						<span class="as-brand__name"><?php bloginfo( 'name' ); ?></span>
						<span class="as-brand__descriptor"><?php esc_html_e( 'A place to settle in', 'atelier-stays' ); ?></span>
					</span>
				</a>
			<?php endif; ?>
		</div>
		<button class="as-menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
			<span><?php esc_html_e( 'Menu', 'atelier-stays' ); ?></span>
			<svg width="20" height="14" viewBox="0 0 20 14" aria-hidden="true"><path d="M1 1h18M1 7h18M1 13h18" fill="none" stroke="currentColor" stroke-width="1.3"/></svg>
		</button>
		<nav id="primary-navigation" class="as-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'atelier-stays' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'atelier_stays_default_menu',
					'items_wrap'     => '<ul>%3$s</ul>',
				)
			);
			?>
			<a class="as-button as-header__cta" href="<?php echo esc_url( home_url( '/#availability' ) ); ?>"><?php esc_html_e( 'Check availability', 'atelier-stays' ); ?></a>
		</nav>
	</div>
</header>
<?php endif; ?>
