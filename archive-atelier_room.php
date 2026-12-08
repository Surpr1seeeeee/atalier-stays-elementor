<?php
/**
 * Rooms archive.
 *
 * @package Atelier_Stays
 */
get_header();
?>
<main id="primary" class="site-main">
	<header class="as-page-hero">
		<div class="as-shell">
			<p class="as-eyebrow"><?php esc_html_e( 'Find your kind of stay', 'atelier-stays' ); ?></p>
			<h1><?php esc_html_e( 'Rooms & residences.', 'atelier-stays' ); ?></h1>
			<p class="as-lede"><?php esc_html_e( 'A considered collection of spaces, each with its own character and the comfort to make it yours.', 'atelier-stays' ); ?></p>
		</div>
	</header>
	<section class="as-shell as-archive">
		<?php if ( have_posts() ) : ?>
			<div class="as-room-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article class="as-room-card">
						<a class="as-room-card__image" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); else : ?>
								<img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&amp;fit=crop&amp;w=900&amp;q=82" alt="">
							<?php endif; ?>
						</a>
						<div class="as-room-card__body">
							<div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p class="as-room-card__meta"><?php echo esc_html( get_the_excerpt() ); ?></p></div>
							<a class="as-room-card__price" href="<?php the_permalink(); ?>"><strong><?php esc_html_e( 'Enquire', 'atelier-stays' ); ?></strong><span><?php esc_html_e( 'for rates', 'atelier-stays' ); ?></span></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="as-pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'Room details are being prepared. Please contact us to plan your stay.', 'atelier-stays' ); ?></p>
			<a class="as-button" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Make an enquiry', 'atelier-stays' ); ?></a>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
