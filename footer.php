<?php
/**
 * Site footer.
 *
 * @package Atelier_Stays
 */
?>
<?php if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) : ?>
<?php else : ?>
<footer class="as-footer">
	<div class="as-shell">
		<div class="as-footer__top">
			<div>
				<div class="as-brand">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a class="as-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<span class="as-brand__mark" aria-hidden="true">A</span>
							<span>
								<span class="as-brand__name"><?php bloginfo( 'name' ); ?></span>
								<span class="as-brand__descriptor"><?php esc_html_e( 'A place to settle in', 'atelier-stays' ); ?></span>
							</span>
						</a>
					<?php endif; ?>
				</div>
				<p class="as-footer__intro"><?php esc_html_e( 'A thoughtful stay, shaped by the neighborhood. Come for a few nights or make yourself at home for a while.', 'atelier-stays' ); ?></p>
			</div>
			<div>
				<p class="as-footer__title"><?php esc_html_e( 'Explore', 'atelier-stays' ); ?></p>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => 'atelier_stays_default_menu',
						'items_wrap'     => '<ul>%3$s</ul>',
					)
				);
				?>
			</div>
			<div>
				<p class="as-footer__title"><?php esc_html_e( 'Say hello', 'atelier-stays' ); ?></p>
				<ul>
					<li><a href="mailto:hello@atelierstays.example">hello@atelierstays.example</a></li>
					<li><a href="tel:+442079460820">+44 (0)20 7946 0820</a></li>
					<li><?php esc_html_e( '12 Garden Lane, London', 'atelier-stays' ); ?></li>
				</ul>
			</div>
		</div>
		<div class="as-footer__bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'atelier-stays' ); ?></span>
			<span><?php esc_html_e( 'Made for memorable stays.', 'atelier-stays' ); ?></span>
		</div>
	</div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
