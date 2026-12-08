<?php
/**
 * Demo homepage content.
 *
 * @package Atelier_Stays
 */
$room_query = new WP_Query(
	array(
		'post_type'      => 'atelier_room',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	)
);
$demo_rooms = array(
	array(
		'title' => __( 'The Garden Suite', 'atelier-stays' ),
		'meta'  => __( '48 m² · 2 guests · king bed', 'atelier-stays' ),
		'price' => '£185',
		'image' => 'photo-1611892440504-42a792e24d32',
	),
	array(
		'title' => __( 'The Corner Residence', 'atelier-stays' ),
		'meta'  => __( '72 m² · 4 guests · kitchen', 'atelier-stays' ),
		'price' => '£240',
		'image' => 'photo-1590490360182-c33d57733427',
	),
	array(
		'title' => __( 'The Atelier Loft', 'atelier-stays' ),
		'meta'  => __( '58 m² · 2 guests · terrace', 'atelier-stays' ),
		'price' => '£210',
		'image' => 'photo-1616486338812-3dadae4b4ace',
	),
);
?>
<section class="as-hero" aria-labelledby="as-home-title">
	<img class="as-hero__image" src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&amp;fit=crop&amp;w=2200&amp;q=88" alt="<?php esc_attr_e( 'Sunlit, understated boutique hotel lounge', 'atelier-stays' ); ?>">
	<div class="as-hero__content">
		<p class="as-eyebrow"><?php esc_html_e( 'A considered stay in the heart of the city', 'atelier-stays' ); ?></p>
		<h1 id="as-home-title"><?php esc_html_e( 'A little more room to feel at home.', 'atelier-stays' ); ?></h1>
		<p class="as-hero__copy"><?php esc_html_e( 'An intimate collection of rooms and residences, made for slow mornings, local discoveries and stays that last a little longer.', 'atelier-stays' ); ?></p>
		<a class="as-button as-button--light" href="#availability"><?php esc_html_e( 'Find your stay', 'atelier-stays' ); ?><span aria-hidden="true">↗</span></a>
	</div>
	<span class="as-hero__meta"><?php esc_html_e( 'London · Est. 2018', 'atelier-stays' ); ?></span>
</section>

<section id="availability" class="as-booking" aria-label="<?php esc_attr_e( 'Request availability', 'atelier-stays' ); ?>">
	<div class="as-shell">
		<?php get_template_part( 'template-parts/booking-form', null, array( 'compact' => true ) ); ?>
	</div>
</section>

<section class="as-section">
	<div class="as-shell">
		<div class="as-section__head">
			<div>
				<p class="as-eyebrow"><?php esc_html_e( 'Stay a little differently', 'atelier-stays' ); ?></p>
				<h2><?php esc_html_e( 'Rooms with a point of view.', 'atelier-stays' ); ?></h2>
				<p class="as-lede"><?php esc_html_e( 'Thoughtful details, tactile materials and room to make the days your own. Choose the space that feels like you.', 'atelier-stays' ); ?></p>
			</div>
			<a class="as-text-link" href="<?php echo esc_url( get_post_type_archive_link( 'atelier_room' ) ); ?>"><?php esc_html_e( 'Explore all rooms', 'atelier-stays' ); ?></a>
		</div>
		<div class="as-room-grid">
			<?php if ( $room_query->have_posts() ) : ?>
				<?php while ( $room_query->have_posts() ) : $room_query->the_post(); ?>
					<article class="as-room-card">
						<a class="as-room-card__image" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); else : ?>
								<img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&amp;fit=crop&amp;w=900&amp;q=82" alt="">
							<?php endif; ?>
							<span class="as-room-card__tag"><?php esc_html_e( 'A guest favourite', 'atelier-stays' ); ?></span>
						</a>
						<div class="as-room-card__body">
							<div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p class="as-room-card__meta"><?php echo esc_html( get_the_excerpt() ); ?></p></div>
							<a class="as-room-card__price" href="<?php the_permalink(); ?>"><strong><?php esc_html_e( 'Enquire', 'atelier-stays' ); ?></strong><span><?php esc_html_e( 'for rates', 'atelier-stays' ); ?></span></a>
						</div>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<?php foreach ( $demo_rooms as $index => $room ) : ?>
					<article class="as-room-card">
						<a class="as-room-card__image" href="#availability">
							<img src="<?php echo esc_url( 'https://images.unsplash.com/' . $room['image'] . '?auto=format&fit=crop&w=900&q=82' ); ?>" alt="<?php echo esc_attr( $room['title'] ); ?>">
							<?php if ( 0 === $index ) : ?><span class="as-room-card__tag"><?php esc_html_e( 'A guest favourite', 'atelier-stays' ); ?></span><?php endif; ?>
						</a>
						<div class="as-room-card__body">
							<div><h3><?php echo esc_html( $room['title'] ); ?></h3><p class="as-room-card__meta"><?php echo esc_html( $room['meta'] ); ?></p></div>
							<div class="as-room-card__price"><strong><?php echo esc_html( $room['price'] ); ?></strong><span><?php esc_html_e( 'from / night', 'atelier-stays' ); ?></span></div>
						</div>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="as-section as-section--paper">
	<div class="as-shell as-split">
		<div class="as-split__image">
			<img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&amp;fit=crop&amp;w=1300&amp;q=86" alt="<?php esc_attr_e( 'Warm, light-filled interior with natural materials', 'atelier-stays' ); ?>">
		</div>
		<div class="as-split__body">
			<p class="as-eyebrow"><?php esc_html_e( 'More than a room key', 'atelier-stays' ); ?></p>
			<h2><?php esc_html_e( 'The good things are just around the corner.', 'atelier-stays' ); ?></h2>
			<p class="as-lede"><?php esc_html_e( 'We believe the best stays feel less like checking in and more like finding your own little corner of the city. That starts with the people, places and rituals that make a neighborhood feel like yours.', 'atelier-stays' ); ?></p>
			<a class="as-text-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Get to know us', 'atelier-stays' ); ?></a>
			<div class="as-stat-row">
				<div class="as-stat"><strong>24/7</strong><span><?php esc_html_e( 'A real person, always', 'atelier-stays' ); ?></span></div>
				<div class="as-stat"><strong>5 min</strong><span><?php esc_html_e( 'From the river walk', 'atelier-stays' ); ?></span></div>
				<div class="as-stat"><strong>12</strong><span><?php esc_html_e( 'One-of-a-kind stays', 'atelier-stays' ); ?></span></div>
			</div>
		</div>
	</div>
</section>

<section class="as-section">
	<div class="as-shell">
		<div class="as-section__head">
			<div>
				<p class="as-eyebrow"><?php esc_html_e( 'Make yourself at home', 'atelier-stays' ); ?></p>
				<h2><?php esc_html_e( 'A stay that fits your kind of day.', 'atelier-stays' ); ?></h2>
			</div>
			<p class="as-lede"><?php esc_html_e( 'For the first coffee, the long lunch, and the walk you didn’t plan to take.', 'atelier-stays' ); ?></p>
		</div>
		<div class="as-experience-grid">
			<a class="as-experience" href="#availability">
				<img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="<?php esc_attr_e( 'Neighborhood restaurant ready for service', 'atelier-stays' ); ?>">
				<span class="as-experience__caption"><h3><?php esc_html_e( 'A table worth lingering at', 'atelier-stays' ); ?></h3><p><?php esc_html_e( 'The places we always send our friends.', 'atelier-stays' ); ?></p></span>
			</a>
			<a class="as-experience" href="#availability">
				<img src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&amp;fit=crop&amp;w=850&amp;q=85" alt="<?php esc_attr_e( 'Quiet riverside walk through the city', 'atelier-stays' ); ?>">
				<span class="as-experience__caption"><h3><?php esc_html_e( 'Room to wander', 'atelier-stays' ); ?></h3><p><?php esc_html_e( 'Little discoveries, just outside.', 'atelier-stays' ); ?></p></span>
			</a>
			<a class="as-experience" href="#availability">
				<img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&amp;fit=crop&amp;w=850&amp;q=85" alt="<?php esc_attr_e( 'Coffee and a slow start to the morning', 'atelier-stays' ); ?>">
				<span class="as-experience__caption"><h3><?php esc_html_e( 'Slow mornings', 'atelier-stays' ); ?></h3><p><?php esc_html_e( 'Good coffee, no hurry.', 'atelier-stays' ); ?></p></span>
			</a>
		</div>
	</div>
</section>

<section class="as-section as-section--olive">
	<div class="as-shell">
		<div class="as-quote">
			<p class="as-eyebrow"><?php esc_html_e( 'A note from a recent guest', 'atelier-stays' ); ?></p>
			<blockquote>“<?php esc_html_e( 'It felt like someone had let us in on the best-kept secret in the city. We stayed three nights and started planning our return before we left.', 'atelier-stays' ); ?>”</blockquote>
			<cite><?php esc_html_e( 'Maya & Oliver · stayed in the Garden Suite', 'atelier-stays' ); ?></cite>
		</div>
	</div>
</section>

<section class="as-section" id="contact">
	<div class="as-shell">
		<div class="as-booking-panel">
			<div>
				<p class="as-eyebrow"><?php esc_html_e( 'Your next good stay starts here', 'atelier-stays' ); ?></p>
				<h2><?php esc_html_e( 'Tell us when you’re thinking of coming.', 'atelier-stays' ); ?></h2>
				<p class="as-booking-panel__note"><?php esc_html_e( 'Send us a few details and our team will get back to you with availability and a thoughtful recommendation. This is a request, not a confirmed reservation.', 'atelier-stays' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/booking-form' ); ?>
		</div>
	</div>
</section>
