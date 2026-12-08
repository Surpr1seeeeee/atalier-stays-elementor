<?php
/**
 * Homepage: use page-builder content when present, otherwise show the theme demo.
 *
 * @package Atelier_Stays
 */
get_header();
?>
<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		if ( atelier_stays_has_page_content( get_the_ID() ) ) {
			the_content();
		} else {
			get_template_part( 'template-parts/home' );
		}
	endwhile;
	?>
</main>
<?php
get_footer();
