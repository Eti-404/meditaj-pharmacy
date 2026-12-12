// WPCode ID: 2009 | Title: Meditaj: Checkout — Name, Address, Division, Phone, Email only | Status: publish
/**
 * Meditaj Pharmacy — Checkout Billing Details (sample image অনুযায়ী):
 *   Name*, Address*, Division*, Phone*, Email address (optional)
 *   + "Create an account?" (WooCommerce setting) + Order notes (optional)
 * Country সবসময় Bangladesh (লুকানো)। Division অর্ডারে City হিসেবেও বসে।
 */
if ( ! defined( 'MEDITAJ_CHECKOUT_LOADED' ) ) {
	define( 'MEDITAJ_CHECKOUT_LOADED', true );

	function meditaj_checkout_divisions() {
		return array(
			''           => 'Select division',
			'Barishal'   => 'Barishal',
			'Chattogram' => 'Chattogram',
			'Dhaka'      => 'Dhaka',
			'Khulna'     => 'Khulna',
			'Mymensingh' => 'Mymensingh',
			'Rajshahi'   => 'Rajshahi',
			'Rangpur'    => 'Rangpur',
			'Sylhet'     => 'Sylhet',
		);
	}

	/* Billing fields: শুধু এই ক'টা */
	add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
		$b   = isset( $fields['billing'] ) && is_array( $fields['billing'] ) ? $fields['billing'] : array();
		$get = function ( $key ) use ( $b ) {
			return isset( $b[ $key ] ) && is_array( $b[ $key ] ) ? $b[ $key ] : array();
		};

		$fields['billing'] = array(
			'billing_first_name' => array_merge( $get( 'billing_first_name' ), array(
				'label'        => 'Name',
				'required'     => true,
				'class'        => array( 'form-row-wide' ),
				'autocomplete' => 'name',
				'priority'     => 10,
			) ),
			'billing_address_1'  => array_merge( $get( 'billing_address_1' ), array(
				'label'       => 'Address',
				'placeholder' => 'House number and street name',
				'required'    => true,
				'class'       => array( 'form-row-wide' ),
				'priority'    => 20,
			) ),
			'billing_division'   => array(
				'type'     => 'select',
				'label'    => 'Division',
				'required' => true,
				'class'    => array( 'form-row-wide' ),
				'options'  => meditaj_checkout_divisions(),
				'priority' => 30,
			),
			'billing_phone'      => array_merge( $get( 'billing_phone' ), array(
				'label'    => 'Phone',
				'required' => true,
				'class'    => array( 'form-row-wide' ),
				'priority' => 40,
			) ),
			'billing_email'      => array_merge( $get( 'billing_email' ), array(
				'label'    => 'Email address',
				'required' => false,
				'class'    => array( 'form-row-wide' ),
				'priority' => 50,
			) ),
			'billing_country'    => array(
				'type'     => 'hidden',
				'label'    => '',
				'default'  => 'BD',
				'required' => false,
				'class'    => array( 'mdj-hidden-field' ),
				'priority' => 99,
			),
		);
		return $fields;
	}, 9999 );

	/* Country সবসময় Bangladesh */
	add_filter( 'default_checkout_billing_country', function () {
		return 'BD';
	} );
	add_filter( 'woocommerce_checkout_get_value', function ( $value, $input ) {
		return ( 'billing_country' === $input ) ? 'BD' : $value;
	}, 10, 2 );

	/* Division ঠিক তালিকা থেকে এসেছে কিনা যাচাই */
	add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
		$div = isset( $data['billing_division'] ) ? (string) $data['billing_division'] : '';
		if ( '' !== $div && ! array_key_exists( $div, meditaj_checkout_divisions() ) ) {
			$errors->add( 'validation', 'Please select a valid division.' );
		}
	}, 10, 2 );

	/* অর্ডারে: country BD, division → city */
	add_action( 'woocommerce_checkout_create_order', function ( $order, $data ) {
		$div = isset( $data['billing_division'] ) ? sanitize_text_field( $data['billing_division'] ) : '';
		$order->set_billing_country( 'BD' );
		if ( $div ) {
			$order->set_billing_city( $div );
			$order->update_meta_data( '_billing_division', $div );
		}
		if ( ! $order->get_shipping_first_name() ) {
			$order->set_shipping_first_name( $order->get_billing_first_name() );
			$order->set_shipping_address_1( $order->get_billing_address_1() );
			$order->set_shipping_phone( $order->get_billing_phone() );
		}
		$order->set_shipping_country( 'BD' );
		if ( $div ) {
			$order->set_shipping_city( $div );
		}
	}, 20, 2 );

	/* Admin অর্ডার পেজে Division দেখানো */
	add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
		$div = $order->get_meta( '_billing_division' );
		if ( $div ) {
			echo '<p><strong>Division:</strong> ' . esc_html( $div ) . '</p>';
		}
	} );

	/* লুকানো country ঘরের সারি দেখা যাবে না */
	add_action( 'wp_enqueue_scripts', function () {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
			return;
		}
		wp_register_style( 'meditaj-checkout', false, array(), '1.0' );
		wp_enqueue_style( 'meditaj-checkout' );
		wp_add_inline_style( 'meditaj-checkout', '.woocommerce-checkout .mdj-hidden-field, .woocommerce-checkout #billing_country_field { display: none !important; }' );
	}, 60 );
}