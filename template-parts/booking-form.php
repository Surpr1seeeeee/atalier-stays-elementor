<?php
/**
 * Booking enquiry form. Submissions are requests only, not confirmed bookings.
 *
 * @package Atelier_Stays
 */
$compact = ! empty( $args['compact'] );
$status  = isset( $_GET['booking'] ) ? sanitize_key( wp_unslash( $_GET['booking'] ) ) : '';
$field_suffix = $compact ? 'compact' : 'full';
?>
<?php if ( 'sent' === $status ) : ?>
	<p class="as-notice" role="status"><?php esc_html_e( 'Thank you — your enquiry has been sent. Our team will be in touch to confirm availability.', 'atelier-stays' ); ?></p>
<?php elseif ( 'error' === $status ) : ?>
	<p class="as-notice as-notice--error" role="alert"><?php esc_html_e( 'We could not send that request. Please check the details or contact us directly.', 'atelier-stays' ); ?></p>
<?php endif; ?>
<?php if ( $compact ) : ?>
<form id="as-availability-search" class="as-booking__form as-booking__form--compact" action="#contact" method="get">
	<div class="as-field">
		<label for="as-arrival-<?php echo esc_attr( $field_suffix ); ?>"><?php esc_html_e( 'Check in', 'atelier-stays' ); ?></label>
		<input id="as-arrival-<?php echo esc_attr( $field_suffix ); ?>" name="arrival" type="date" required>
	</div>
	<div class="as-field">
		<label for="as-departure-<?php echo esc_attr( $field_suffix ); ?>"><?php esc_html_e( 'Check out', 'atelier-stays' ); ?></label>
		<input id="as-departure-<?php echo esc_attr( $field_suffix ); ?>" name="departure" type="date" required>
	</div>
	<div class="as-field">
		<label for="as-guests-<?php echo esc_attr( $field_suffix ); ?>"><?php esc_html_e( 'Guests', 'atelier-stays' ); ?></label>
		<select id="as-guests-<?php echo esc_attr( $field_suffix ); ?>" name="guests" required>
			<option value=""><?php esc_html_e( 'Select', 'atelier-stays' ); ?></option>
			<?php for ( $guest_count = 1; $guest_count <= 8; $guest_count++ ) : ?>
				<option value="<?php echo esc_attr( $guest_count ); ?>"><?php echo esc_html( $guest_count ); ?></option>
			<?php endfor; ?>
		</select>
	</div>
	<button class="as-button" type="submit"><?php esc_html_e( 'Request availability', 'atelier-stays' ); ?><span aria-hidden="true">↗</span></button>
</form>
<?php else : ?>
<form id="as-contact-booking" class="as-booking__form as-form-grid" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
	<input type="hidden" name="action" value="atelier_stays_booking">
	<?php wp_nonce_field( 'atelier_stays_booking', 'atelier_stays_booking_nonce' ); ?>
	<div class="as-field">
		<label for="as-arrival"><?php esc_html_e( 'Check in', 'atelier-stays' ); ?></label>
		<input id="as-arrival" name="arrival" type="date" required>
	</div>
	<div class="as-field">
		<label for="as-departure"><?php esc_html_e( 'Check out', 'atelier-stays' ); ?></label>
		<input id="as-departure" name="departure" type="date" required>
	</div>
	<div class="as-field">
		<label for="as-guests"><?php esc_html_e( 'Guests', 'atelier-stays' ); ?></label>
		<select id="as-guests" name="guests" required>
			<option value=""><?php esc_html_e( 'Select', 'atelier-stays' ); ?></option>
			<?php for ( $guest_count = 1; $guest_count <= 8; $guest_count++ ) : ?>
				<option value="<?php echo esc_attr( $guest_count ); ?>"><?php echo esc_html( $guest_count ); ?></option>
			<?php endfor; ?>
		</select>
	</div>
	<div class="as-field">
		<label for="as-name"><?php esc_html_e( 'Your name', 'atelier-stays' ); ?></label>
		<input id="as-name" name="guest_name" type="text" maxlength="100" autocomplete="name" required>
	</div>
	<div class="as-field">
		<label for="as-email"><?php esc_html_e( 'Email address', 'atelier-stays' ); ?></label>
		<input id="as-email" name="guest_email" type="email" maxlength="254" autocomplete="email" required>
	</div>
	<div class="as-field">
		<label for="as-room"><?php esc_html_e( 'Room preference', 'atelier-stays' ); ?></label>
		<input id="as-room" name="room_preference" type="text" maxlength="100">
	</div>
	<div class="as-field as-field--wide">
		<label for="as-message"><?php esc_html_e( 'Anything else we should know?', 'atelier-stays' ); ?></label>
		<textarea id="as-message" name="guest_message" rows="3" maxlength="2000"></textarea>
	</div>
	<p class="as-form-privacy">
		<?php esc_html_e( 'We’ll use these details only to reply to your enquiry.', 'atelier-stays' ); ?>
		<?php if ( get_privacy_policy_url() ) : ?>
			<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Read our privacy policy.', 'atelier-stays' ); ?></a>
		<?php endif; ?>
	</p>
	<div class="as-field" hidden aria-hidden="true">
		<label for="as-company"><?php esc_html_e( 'Company website', 'atelier-stays' ); ?></label>
		<input id="as-company" name="company_website" type="text" tabindex="-1" autocomplete="off">
	</div>
	<button class="as-button" type="submit"><?php esc_html_e( 'Send my enquiry', 'atelier-stays' ); ?><span aria-hidden="true">↗</span></button>
</form>
<?php endif; ?>
