<?php
/**
 * Main template.
 *
 * @package Atelier_Stays
 */
get_header();
?>
<main id="primary" class="site-main">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'as-article' ); ?>>
				<header class="as-page-hero">
					<div class="as-shell">
						<p class="as-eyebrow"><?php esc_html_e( 'Stories & notes', 'atelier-stays' ); ?></p>
						<h1><?php the_title(); ?></h1>
					</div>
				</header>
				<div class="as-shell">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large', array( 'class' => 'as-article__image' ) ); ?>
					<?php endif; ?>
					<div class="as-article__content"><?php the_content(); ?></div>
				</div>
			</article>
		<?php endwhile; ?>
		<div class="as-shell as-pagination"><?php the_posts_pagination(); ?></div>
	<?php else : ?>
		<section class="as-page-hero"><div class="as-shell"><p class="as-eyebrow"><?php esc_html_e( 'Nothing here just yet', 'atelier-stays' ); ?></p><h1><?php esc_html_e( 'A little quiet for now.', 'atelier-stays' ); ?></h1></div></section>
	<?php endif; ?>
</main>
<?php
get_footer();
