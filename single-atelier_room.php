<?php
/**
 * Individual room page.
 *
 * @package Atelier_Stays
 */
get_header();
?>
<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="as-page-hero">
			<div class="as-shell">
				<p class="as-eyebrow"><?php esc_html_e( 'A room to make your own', 'atelier-stays' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<p class="as-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
			</div>
		</header>
		<article <?php post_class( 'as-shell as-article' ); ?>>
			<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'full', array( 'class' => 'as-article__image' ) ); endif; ?>
			<div class="as-article__content"><?php the_content(); ?></div>
			<p><a class="as-button" href="<?php echo esc_url( home_url( '/#availability' ) ); ?>"><?php esc_html_e( 'Request availability', 'atelier-stays' ); ?><span aria-hidden="true">↗</span></a></p>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
