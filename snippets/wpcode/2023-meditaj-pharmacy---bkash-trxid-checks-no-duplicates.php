// WPCode ID: 2023 | Title: Meditaj Pharmacy - bKash TrxID checks (no duplicates) | Status: publish
/**
 * Meditaj Pharmacy - extra checks for the bKash manual payment
 * (plugin: Bangladeshi Payment Gateways, gateway id "woo_bkash").
 *
 * 1. Sender number must be a valid 11-digit BD mobile number.
 * 2. Transaction ID must look like a bKash TrxID (8-12 letters/numbers).
 * 3. The same Transaction ID cannot be used in more than one order.
 * 4. Saved TrxIDs are stored in UPPERCASE without spaces, so later checks match.
 */

if ( ! function_exists( 'mdtj_bkash_clean_trx' ) ) {
	function mdtj_bkash_clean_trx( $value ) {
		return strtoupper( preg_replace( '/\s+/', '', sanitize_text_field( wp_unslash( $value ) ) ) );
	}
}

// Validate on the classic checkout ([woocommerce_checkout]).
add_action(
	'woocommerce_after_checkout_validation',
	function ( $data, $errors ) {
		if ( empty( $data['payment_method'] ) || 'woo_bkash' !== $data['payment_method'] ) {
			return;
		}

		$number = isset( $_POST['bkash_acc_no'] ) ? preg_replace( '/\s+/', '', sanitize_text_field( wp_unslash( $_POST['bkash_acc_no'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$trx    = isset( $_POST['bkash_trans_id'] ) ? mdtj_bkash_clean_trx( $_POST['bkash_trans_id'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

		if ( '' !== $number && ! preg_match( '/^01[3-9][0-9]{8}$/', $number ) ) {
			$errors->add( 'mdtj_bkash_number', 'Please enter a valid 11-digit bKash number (for example 01XXXXXXXXX).' );
		}

		// Empty TrxID: the plugin already shows a "required" error.
		if ( '' === $trx ) {
			return;
		}

		if ( ! preg_match( '/^[A-Z0-9]{8,12}$/', $trx ) ) {
			$errors->add( 'mdtj_bkash_trx_format', 'Please enter a valid bKash Transaction ID (letters and numbers only, as shown in your bKash message).' );
			return;
		}

		$used = wc_get_orders(
			array(
				'limit'      => 1,
				'return'     => 'ids',
				'status'     => array_keys( wc_get_order_statuses() ),
				'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'     => 'woo_bkash_trans_id',
						'value'   => $trx,
						'compare' => '=',
					),
				),
			)
		);

		if ( ! empty( $used ) ) {
			$errors->add( 'mdtj_bkash_trx_used', 'This bKash Transaction ID has already been used for another order. Please check your Transaction ID, or call 01743919799 / 01575660275 for help.' );
		}
	},
	10,
	2
);

// After the plugin saves the TrxID (priority 10), store a clean UPPERCASE copy.
add_action(
	'woocommerce_checkout_update_order_meta',
	function ( $order_id ) {
		if ( empty( $_POST['payment_method'] ) || 'woo_bkash' !== $_POST['payment_method'] || empty( $_POST['bkash_trans_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}

		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}

		$trx = mdtj_bkash_clean_trx( $_POST['bkash_trans_id'] ); // phpcs:ignore WordPress.Security.NonceVerification
		$order->update_meta_data( 'woo_bkash_trans_id', $trx );
		$order->save();
		update_post_meta( $order_id, 'woo_bkash_trans_id', $trx );
	},
	20
);