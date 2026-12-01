<?php
defined( 'ABSPATH' ) || exit;

function fl_contact_recipient() {
	$email = get_option( 'fl_contact_recipient', 'info@fiberlan.pl' );
	return is_string( $email ) && is_email( $email ) ? $email : 'info@fiberlan.pl';
}

add_action( 'admin_menu', static function () {
	add_submenu_page( 'fiberlan-manager', 'Formularz kontaktowy', 'Formularz', 'manage_options', 'fiberlan-contact', 'fl_contact_settings_page' );
}, 20 );

add_action( 'admin_init', static function () {
	register_setting( 'fl_contact_settings', 'fl_contact_recipient', array(
		'type' => 'string',
		'default' => 'info@fiberlan.pl',
		'sanitize_callback' => static function ( $value ) {
			$email = is_string( $value ) ? trim( $value ) : '';
			if ( ! is_email( $email ) ) {
				add_settings_error( 'fl_contact_recipient', 'fl_invalid_recipient', 'Wpisz poprawny adres e-mail. Zachowano poprzednie ustawienie.' );
				return fl_contact_recipient();
			}
			return $email;
		},
	) );

	add_settings_section( 'fl_contact_delivery', 'Odbiorca zapytań PL i EN', '__return_empty_string', 'fiberlan-contact' );
	add_settings_field( 'fl_contact_recipient', 'Adres e-mail odbiorcy', static function () {
		printf( '<input id="fl_contact_recipient" class="regular-text" name="fl_contact_recipient" type="email" value="%s" maxlength="254" required aria-describedby="fl-contact-delivery-description">', esc_attr( fl_contact_recipient() ) );
		echo '<p id="fl-contact-delivery-description" class="description">Zapytania z obu wersji językowych trafiają na ten adres. Odpowiedź na otrzymaną wiadomość trafi do osoby, która wypełniła formularz.</p>';
	}, 'fiberlan-contact', 'fl_contact_delivery', array( 'label_for' => 'fl_contact_recipient' ) );
} );

function fl_contact_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Formularz kontaktowy</h1>';
	settings_errors();
	echo '<form action="options.php" method="post">';
	settings_fields( 'fl_contact_settings' );
	do_settings_sections( 'fiberlan-contact' );
	submit_button();
	echo '</form></div>';
}

function fl_contact_fields() {
	return array(
		'name' => array( 'text', 120, 'name', true ),
		'company' => array( 'text', 150, 'organization', false ),
		'email' => array( 'email', 254, 'email', true ),
		'phone' => array( 'tel', 50, 'tel', false ),
		'subject' => array( 'text', 150, 'off', true ),
		'message' => array( 'textarea', 5000, 'off', true ),
	);
}

function fl_contact_labels( $lang ) {
	$labels = 'en' === $lang
		? array( 'Full name', 'Company (optional)', 'Email address', 'Phone (optional)', 'Subject', 'Message', 'I have read the information on how my data is processed.', 'Privacy policy', 'Send message', 'Thank you. Your message has been sent.', 'Please check the marked fields.', 'Sending is temporarily unavailable. Please try again or call us.', 'Too many attempts. Please try again in a few minutes.' )
		: array( 'Imię i nazwisko', 'Firma (opcjonalnie)', 'Adres e-mail', 'Telefon (opcjonalnie)', 'Temat', 'Wiadomość', 'Zapoznałem się z informacją o przetwarzaniu danych.', 'Polityka prywatności', 'Wyślij wiadomość', 'Dziękujemy. Twoja wiadomość została wysłana.', 'Sprawdź zaznaczone pola.', 'Wysyłka jest chwilowo niedostępna. Spróbuj ponownie lub zadzwoń.', 'Za dużo prób. Spróbuj ponownie za kilka minut.' );
	return array_combine( array( 'name', 'company', 'email', 'phone', 'subject', 'message', 'privacy', 'policy', 'submit', 'success', 'invalid', 'failure', 'limited' ), $labels );
}

function fl_post_string( $key ) {
	return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
}

function fl_contact_submit( $id ) {
	$result = array( 'status' => 'invalid', 'values' => array(), 'errors' => array() );
	if ( ! wp_verify_nonce( fl_post_string( 'fl_nonce' ), 'fl_contact_' . $id ) || '' !== fl_post_string( 'fl_website' ) ) {
		status_header( 400 );
		return $result;
	}
	$key = 'fl_contact_' . hash_hmac( 'sha256', $_SERVER['REMOTE_ADDR'] ?? '', wp_salt( 'nonce' ) );
	$attempts = (int) get_transient( $key );
	if ( $attempts >= 5 ) {
		$result['status'] = 'limited';
		status_header( 429 );
		return $result;
	}
	set_transient( $key, $attempts + 1, 10 * MINUTE_IN_SECONDS );

	foreach ( fl_contact_fields() as $field => list( $type, $max, $autocomplete, $required ) ) {
		$raw = trim( fl_post_string( 'fl_' . $field ) );
		$value = 'textarea' === $type ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		$result['values'][ $field ] = wp_html_excerpt( $value, $max );
		if ( ( $required && '' === $value ) || strlen( $raw ) > 4 * $max || mb_strlen( $value ) > $max || ( 'email' === $type && ( ! is_email( $raw ) || $value !== $raw ) ) ) {
			$result['errors'][ $field ] = true;
		}
	}
	if ( '1' !== fl_post_string( 'fl_privacy' ) ) {
		$result['errors']['privacy'] = true;
	}
	if ( $result['errors'] ) {
		status_header( 422 );
		return $result;
	}

	$v = $result['values'];
	$body = sprintf( "Imię i nazwisko: %s\nFirma: %s\nE-mail: %s\nTelefon: %s\n\n%s", $v['name'], $v['company'], $v['email'], $v['phone'], $v['message'] );
	if ( ! wp_mail( fl_contact_recipient(), '[FIBERLAN] ' . $v['subject'], $body, array( 'Reply-To: ' . $v['email'] ) ) ) {
		$result['status'] = 'failure';
		status_header( 503 );
		return $result;
	}
	$receipt = wp_generate_password( 32, false );
	set_transient( 'fl_received_' . $receipt, $id, 5 * MINUTE_IN_SECONDS );
	$query = array( 'received' => $receipt ) + fl_campaign_args();
	wp_safe_redirect( add_query_arg( $query, get_permalink( $id ) ) . '#fl-form-status', 303 );
	exit;
}

add_action( 'template_redirect', static function () {
	$id = get_queried_object_id();
	if ( ! is_page() || ! has_block( 'fiberlan/contact', $id ) ) {
		return;
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();
	do_action( 'litespeed_control_set_nocache', 'FIBERLAN contact form' );
	if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && 'contact' === fl_post_string( 'fl_action' ) ) {
		$GLOBALS['fl_contact_result'] = fl_contact_submit( $id );
	}
} );

function fl_contact_render( $attrs ) {
	$id = get_queried_object_id();
	$lang = fl_page_lang( $id );
	$a = fl_block_values( 'contact', $attrs, $lang );
	$result = $GLOBALS['fl_contact_result'] ?? array( 'values' => array(), 'errors' => array(), 'status' => '' );
	$receipt = $_GET['received'] ?? '';
	$success = is_string( $receipt ) && preg_match( '/^[a-z0-9]{32}$/iD', $receipt ) && $id && (int) get_transient( 'fl_received_' . $receipt ) === $id;
	if ( $success ) {
		$success = delete_transient( 'fl_received_' . $receipt );
		if ( $success ) {
			wp_enqueue_script( 'fiberlan-lead' );
		}
	}
	$status = $success ? 'success' : $result['status'];
	ob_start();
	?>
	<form class="fl-form" id="formularz" method="post" data-fl-sending="<?php echo esc_attr( 'en' === $lang ? 'Sending…' : 'Wysyłanie…' ); ?>">
		<?php if ( $status ) : ?>
			<p id="fl-form-status" tabindex="-1" class="fl-form-status <?php echo $success ? 'is-success' : 'is-error'; ?>" role="<?php echo $success ? 'status' : 'alert'; ?>"<?php if ( $success ) { printf( ' data-fiberlan-lead="%s"', esc_attr( $lang ) ); } ?>><?php echo esc_html( $a[ $status ] ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="fl_action" value="contact">
		<?php wp_nonce_field( 'fl_contact_' . $id, 'fl_nonce', false ); ?>
		<div hidden><label>Website<input type="text" name="fl_website" tabindex="-1" autocomplete="off"></label></div>
		<p class="fl-form-required"><?php echo esc_html( 'en' === $lang ? '* Required fields' : '* Pola wymagane' ); ?></p>
		<div class="fl-form-grid">
			<?php foreach ( fl_contact_fields() as $field => list( $type, $max, $autocomplete, $required ) ) :
				$value = $result['values'][ $field ] ?? '';
				$invalid = isset( $result['errors'][ $field ] ) ? ' aria-invalid="true" aria-describedby="fl-form-status"' : '';
				?>
				<label class="fl-field fl-field-<?php echo esc_attr( $field ); ?>">
					<span><?php echo esc_html( $a[ $field ] . ( $required ? ' *' : '' ) ); ?></span>
					<?php if ( 'textarea' === $type ) : ?>
						<textarea name="fl_message" rows="6" maxlength="<?php echo (int) $max; ?>" required<?php echo $invalid; ?>><?php echo esc_textarea( $value ); ?></textarea>
					<?php else : ?>
						<input name="fl_<?php echo esc_attr( $field ); ?>" type="<?php echo esc_attr( $type ); ?>" maxlength="<?php echo (int) $max; ?>" autocomplete="<?php echo esc_attr( $autocomplete ); ?>" value="<?php echo esc_attr( $value ); ?>"<?php echo $required ? ' required' : ''; echo $invalid; ?>>
					<?php endif; ?>
				</label>
			<?php endforeach; ?>
		</div>
		<div class="fl-form-consent">
			<label class="fl-form-privacy">
				<input type="checkbox" name="fl_privacy" value="1" required<?php echo isset( $result['errors']['privacy'] ) ? ' aria-invalid="true" aria-describedby="fl-form-status"' : ''; ?><?php checked( '1', fl_post_string( 'fl_privacy' ) ); ?>>
				<span><?php echo esc_html( $a['privacy'] ); ?></span>
			</label>
			<a href="<?php echo esc_url( $a['policyUrl'] ); ?>"><?php echo esc_html( $a['policy'] ); ?></a>
		</div>
		<button class="wp-element-button" type="submit"><span><?php echo esc_html( $a['submit'] ); ?></span></button>
		<p class="screen-reader-text fl-form-progress" role="status"></p>
	</form>
	<?php
	return ob_get_clean();
}
