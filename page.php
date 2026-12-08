<?php
/**
 * Page template; Elementor page content is rendered inside the theme shell.
 *
 * @package Atelier_Stays
 */
get_header();
?>
<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php if ( post_password_required() ) : ?>
			<div class="as-shell as-article"><?php the_content(); ?></div>
		<?php elseif ( atelier_stays_has_page_content( get_the_ID() ) ) : ?>
			<?php the_content(); ?>
		<?php else : ?>
			<header class="as-page-hero"><div class="as-shell"><p class="as-eyebrow"><?php esc_html_e( 'Atelier Stays', 'atelier-stays' ); ?></p><h1><?php the_title(); ?></h1></div></header>
			<div class="as-shell as-article"><?php esc_html_e( 'Edit this page in Elementor or add page content in the WordPress editor.', 'atelier-stays' ); ?></div>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
