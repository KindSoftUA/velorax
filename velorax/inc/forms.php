<?php
/**
 * Working Contact & Newsletter Form Handler (AJAX + admin-post fallback),
 * wp_mail() delivery, database persistence, and Appearance -> Velorax Inbox viewer.
 *
 * @package Velorax
 * @since   1.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Process a Contact or Newsletter submission safely.
 *
 * @param array $raw_data Unslashed POST payload.
 * @return array{success:bool,message:string,form_type:string}
 */
function velorax_process_form_submission( $raw_data ) {
	$form_type = isset( $raw_data['form_type'] ) ? sanitize_key( $raw_data['form_type'] ) : 'contact';

	// Honeypot anti-spam check.
	$honeypot = isset( $raw_data['nx_website'] ) ? sanitize_text_field( $raw_data['nx_website'] ) : '';
	if ( ! empty( $honeypot ) ) {
		return array(
			'success'   => false,
			'form_type' => $form_type,
			'message'   => esc_html__( 'Spam check triggered.', 'velorax' ),
		);
	}

	$email = isset( $raw_data['email'] ) ? sanitize_email( $raw_data['email'] ) : '';
	if ( ! is_email( $email ) ) {
		return array(
			'success'   => false,
			'form_type' => $form_type,
			'message'   => esc_html__( 'Please enter a valid email address.', 'velorax' ),
		);
	}

	$recipient = sanitize_email( get_theme_mod( 'velorax_form_recipient_email', get_option( 'admin_email' ) ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = get_option( 'admin_email' );
	}
	$site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$now       = current_time( 'mysql' );

	if ( 'newsletter' === $form_type ) {
		$subscribers = get_option( 'velorax_newsletter_subscribers', array() );
		if ( ! is_array( $subscribers ) ) {
			$subscribers = array();
		}

		// Normalize legacy flat email array into structured records.
		$normalized = array();
		$exists     = false;
		foreach ( $subscribers as $entry ) {
			if ( is_string( $entry ) ) {
				$entry_email = sanitize_email( $entry );
				if ( $entry_email ) {
					$normalized[ strtolower( $entry_email ) ] = array(
						'email' => $entry_email,
						'date'  => $now,
					);
				}
			} elseif ( is_array( $entry ) && ! empty( $entry['email'] ) ) {
				$entry_email = sanitize_email( $entry['email'] );
				if ( $entry_email ) {
					$normalized[ strtolower( $entry_email ) ] = array(
						'email' => $entry_email,
						'date'  => isset( $entry['date'] ) ? sanitize_text_field( $entry['date'] ) : $now,
					);
				}
			}
		}

		$email_key = strtolower( $email );
		if ( isset( $normalized[ $email_key ] ) ) {
			return array(
				'success'   => true,
				'form_type' => 'newsletter',
				'message'   => esc_html__( 'You are already subscribed to our updates!', 'velorax' ),
			);
		}

		$normalized[ $email_key ] = array(
			'email' => $email,
			'date'  => $now,
		);
		update_option( 'velorax_newsletter_subscribers', array_values( $normalized ), false );

		$admin_subject = sprintf( '[%s] New Newsletter Subscriber', $site_name );
		$admin_body    = sprintf( "New subscriber: %s\nSubscribed at: %s\nManage subscribers in Appearance -> Velorax Inbox.", $email, $now );
		wp_mail( $recipient, $admin_subject, $admin_body );

		if ( get_theme_mod( 'velorax_newsletter_send_welcome', true ) ) {
			$welcome_subject = sprintf( 'Welcome to %s updates', $site_name );
			$welcome_body    = sprintf(
				"Thanks for subscribing to %s!\n\nYou will receive our monthly product releases, benchmarks, and engineering notes.\n\nVisit us anytime: %s",
				$site_name,
				home_url( '/' )
			);
			wp_mail( $email, $welcome_subject, $welcome_body );
		}

		do_action( 'velorax_newsletter_subscribed', $email );

		return array(
			'success'   => true,
			'form_type' => 'newsletter',
			'message'   => esc_html__( 'Subscribed! Thanks for joining our mailing list.', 'velorax' ),
		);
	}

	// Contact / Demo Request form.
	$name      = isset( $raw_data['name'] ) ? sanitize_text_field( $raw_data['name'] ) : '';
	$team_size = isset( $raw_data['team_size'] ) ? sanitize_text_field( $raw_data['team_size'] ) : '';
	$message   = isset( $raw_data['message'] ) ? sanitize_textarea_field( $raw_data['message'] ) : '';

	if ( empty( $name ) ) {
		return array(
			'success'   => false,
			'form_type' => 'contact',
			'message'   => esc_html__( 'Please enter your full name.', 'velorax' ),
		);
	}

	$subject = sprintf( '[%s] New Contact Inquiry from %s', $site_name, $name );
	$body    = sprintf(
		"Name: %s\nWork Email: %s\nTeam Size: %s\nSubmitted: %s\n\nMessage:\n%s",
		$name,
		$email,
		$team_size ? $team_size : '-',
		$now,
		$message ? $message : '-'
	);

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $email ),
	);

	$mail_sent = (bool) wp_mail( $recipient, $subject, $body, $headers );

	// Persist submission in WordPress options so inquiries are never lost even if SMTP is unconfigured.
	$submissions = get_option( 'velorax_contact_submissions', array() );
	if ( ! is_array( $submissions ) ) {
		$submissions = array();
	}
	array_unshift(
		$submissions,
		array(
			'id'        => uniqid( 'vlx_', false ),
			'date'      => $now,
			'name'      => $name,
			'email'     => $email,
			'team_size' => $team_size,
			'message'   => $message,
			'mail_sent' => $mail_sent,
		)
	);
	$submissions = array_slice( $submissions, 0, 200 );
	update_option( 'velorax_contact_submissions', $submissions, false );

	do_action( 'velorax_contact_submitted', $name, $email, $team_size, $message, $mail_sent );

	return array(
		'success'   => true,
		'form_type' => 'contact',
		'message'   => esc_html__( 'Request sent! We received your message and will reply shortly.', 'velorax' ),
	);
}

/**
 * Handle AJAX submission.
 */
function velorax_handle_ajax_form() {
	check_ajax_referer( 'velorax_form_nonce', 'nonce' );
	$result = velorax_process_form_submission( wp_unslash( $_POST ) );

	if ( $result['success'] ) {
		wp_send_json_success( array( 'message' => $result['message'] ) );
	}
	wp_send_json_error( array( 'message' => $result['message'] ), 400 );
}
add_action( 'wp_ajax_velorax_submit_form', 'velorax_handle_ajax_form' );
add_action( 'wp_ajax_nopriv_velorax_submit_form', 'velorax_handle_ajax_form' );

/**
 * Handle non-JS POST submission fallback via admin-post.php.
 */
function velorax_handle_post_form() {
	check_admin_referer( 'velorax_form_nonce', 'nonce' );
	$result   = velorax_process_form_submission( wp_unslash( $_POST ) );
	$redirect = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : home_url( '/' );

	$redirect = add_query_arg(
		array(
			'velorax_form'   => $result['form_type'],
			'velorax_status' => $result['success'] ? 'success' : 'error',
		),
		$redirect
	);

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_velorax_submit_form', 'velorax_handle_post_form' );
add_action( 'admin_post_nopriv_velorax_submit_form', 'velorax_handle_post_form' );

/**
 * Export Newsletter Subscribers as CSV (admin only, zero fopen calls).
 */
function velorax_export_subscribers_csv() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized request.', 'velorax' ) );
	}
	check_admin_referer( 'velorax_export_subscribers' );

	$subscribers = get_option( 'velorax_newsletter_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=velorax-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );

	echo "Email,Subscribed Date\n";
	foreach ( $subscribers as $row ) {
		$email = is_string( $row ) ? $row : ( isset( $row['email'] ) ? $row['email'] : '' );
		$date  = is_array( $row ) && isset( $row['date'] ) ? $row['date'] : '';
		if ( $email ) {
			printf( "\"%s\",\"%s\"\n", esc_html( str_replace( '"', '""', $email ) ), esc_html( str_replace( '"', '""', $date ) ) );
		}
	}
	exit;
}
add_action( 'admin_post_velorax_export_subscribers', 'velorax_export_subscribers_csv' );

/**
 * Register Appearance -> Velorax Inbox admin page to view submissions & subscribers.
 */
function velorax_register_inbox_page() {
	add_theme_page(
		esc_html__( 'Velorax Inbox', 'velorax' ),
		esc_html__( 'Velorax Inbox', 'velorax' ),
		'manage_options',
		'velorax-inbox',
		'velorax_render_inbox_page'
	);
}
add_action( 'admin_menu', 'velorax_register_inbox_page' );

/**
 * Render the Contact Submissions & Newsletter Subscribers admin screen.
 */
function velorax_render_inbox_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Handle row deletions safely.
	if ( isset( $_GET['delete_contact'], $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'velorax_delete_item' ) ) {
		$del_id      = sanitize_text_field( wp_unslash( $_GET['delete_contact'] ) );
		$submissions = get_option( 'velorax_contact_submissions', array() );
		$submissions = array_values(
			array_filter(
				is_array( $submissions ) ? $submissions : array(),
				function( $item ) use ( $del_id ) {
					return ! isset( $item['id'] ) || $item['id'] !== $del_id;
				}
			)
		);
		update_option( 'velorax_contact_submissions', $submissions, false );
	}

	if ( isset( $_GET['delete_subscriber'], $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'velorax_delete_item' ) ) {
		$del_email   = strtolower( sanitize_email( wp_unslash( $_GET['delete_subscriber'] ) ) );
		$subscribers = get_option( 'velorax_newsletter_subscribers', array() );
		$subscribers = array_values(
			array_filter(
				is_array( $subscribers ) ? $subscribers : array(),
				function( $item ) use ( $del_email ) {
					$em = is_string( $item ) ? $item : ( isset( $item['email'] ) ? $item['email'] : '' );
					return strtolower( $em ) !== $del_email;
				}
			)
		);
		update_option( 'velorax_newsletter_subscribers', $subscribers, false );
	}

	$submissions = get_option( 'velorax_contact_submissions', array() );
	$subscribers = get_option( 'velorax_newsletter_subscribers', array() );
	$recipient   = get_theme_mod( 'velorax_form_recipient_email', get_option( 'admin_email' ) );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Velorax Forms & Newsletter Inbox', 'velorax' ); ?></h1>
		<p>
			<?php
			printf(
				/* translators: %s: recipient email address */
				esc_html__( 'Notifications are sent via wp_mail() to %s (editable under Appearance → Customize → Velorax Theme Options → 12. Contact & Newsletter). All inquiries and subscribers are also stored here.', 'velorax' ),
				'<strong>' . esc_html( $recipient ) . '</strong>'
			);
			?>
		</p>

		<h2><?php esc_html_e( 'Contact Form Submissions', 'velorax' ); ?> (<?php echo is_array( $submissions ) ? count( $submissions ) : 0; ?>)</h2>
		<table class="widefat striped" style="max-width:1040px;margin-bottom:28px;">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Date', 'velorax' ); ?></th>
					<th><?php esc_html_e( 'Name', 'velorax' ); ?></th>
					<th><?php esc_html_e( 'Email', 'velorax' ); ?></th>
					<th><?php esc_html_e( 'Team Size', 'velorax' ); ?></th>
					<th><?php esc_html_e( 'Message', 'velorax' ); ?></th>
					<th><?php esc_html_e( 'Email Delivery', 'velorax' ); ?></th>
					<th><?php esc_html_e( 'Action', 'velorax' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $submissions ) && is_array( $submissions ) ) : ?>
					<?php foreach ( $submissions as $row ) : ?>
						<?php
						$del_url = wp_nonce_url(
							admin_url( 'themes.php?page=velorax-inbox&delete_contact=' . rawurlencode( isset( $row['id'] ) ? $row['id'] : '' ) ),
							'velorax_delete_item'
						);
						?>
						<tr>
							<td><?php echo esc_html( isset( $row['date'] ) ? $row['date'] : '' ); ?></td>
							<td><strong><?php echo esc_html( isset( $row['name'] ) ? $row['name'] : '' ); ?></strong></td>
							<td><a href="mailto:<?php echo esc_attr( isset( $row['email'] ) ? $row['email'] : '' ); ?>"><?php echo esc_html( isset( $row['email'] ) ? $row['email'] : '' ); ?></a></td>
							<td><?php echo esc_html( isset( $row['team_size'] ) ? $row['team_size'] : '' ); ?></td>
							<td><?php echo esc_html( isset( $row['message'] ) ? $row['message'] : '' ); ?></td>
							<td><?php echo ! empty( $row['mail_sent'] ) ? esc_html__( 'Sent', 'velorax' ) : esc_html__( 'Saved (SMTP inactive)', 'velorax' ); ?></td>
							<td><a href="<?php echo esc_url( $del_url ); ?>" class="button button-small"><?php esc_html_e( 'Delete', 'velorax' ); ?></a></td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr><td colspan="7"><?php esc_html_e( 'No contact inquiries received yet.', 'velorax' ); ?></td></tr>
				<?php endif; ?>
			</tbody>
		</table>

		<h2>
			<?php esc_html_e( 'Newsletter Subscribers', 'velorax' ); ?> (<?php echo is_array( $subscribers ) ? count( $subscribers ) : 0; ?>)
			<?php if ( ! empty( $subscribers ) ) : ?>
				<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=velorax_export_subscribers' ), 'velorax_export_subscribers' ) ); ?>">
					<?php esc_html_e( 'Export CSV', 'velorax' ); ?>
				</a>
			<?php endif; ?>
		</h2>
		<table class="widefat striped" style="max-width:720px;">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Subscriber Email', 'velorax' ); ?></th>
					<th><?php esc_html_e( 'Subscribed At', 'velorax' ); ?></th>
					<th><?php esc_html_e( 'Action', 'velorax' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $subscribers ) && is_array( $subscribers ) ) : ?>
					<?php foreach ( $subscribers as $sub ) : ?>
						<?php
						$sub_email = is_string( $sub ) ? $sub : ( isset( $sub['email'] ) ? $sub['email'] : '' );
						$sub_date  = is_array( $sub ) && isset( $sub['date'] ) ? $sub['date'] : '-';
						$del_sub   = wp_nonce_url(
							admin_url( 'themes.php?page=velorax-inbox&delete_subscriber=' . rawurlencode( $sub_email ) ),
							'velorax_delete_item'
						);
						?>
						<tr>
							<td><strong><?php echo esc_html( $sub_email ); ?></strong></td>
							<td><?php echo esc_html( $sub_date ); ?></td>
							<td><a href="<?php echo esc_url( $del_sub ); ?>" class="button button-small"><?php esc_html_e( 'Remove', 'velorax' ); ?></a></td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr><td colspan="3"><?php esc_html_e( 'No subscribers yet.', 'velorax' ); ?></td></tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}
