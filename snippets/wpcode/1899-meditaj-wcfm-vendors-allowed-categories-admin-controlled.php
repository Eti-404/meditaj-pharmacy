// WPCode ID: 1899 | Title: Meditaj: WCFM vendors — allowed categories (admin controlled) | Status: publish
/**
 * Meditaj Pharmacy — WCFM vendor-রা পণ্য যোগ/edit করার সময় শুধু admin-এর বেছে দেওয়া
 * ক্যাটাগরি (আর তাদের সব সাবক্যাটাগরি) দেখবে ও বেছে নিতে পারবে। Admin-এর জন্য কোনো সীমা নেই।
 *
 * Admin নিয়ন্ত্রণ: Products → Categories → কোনো ক্যাটাগরি Edit →
 * "Vendor-রা এই ক্যাটাগরি বাছতে পারবে" টিক দিন / তুলে দিন।
 * ক্যাটাগরি তালিকায় "Vendor" কলামে ✓ দেখে বোঝা যাবে কোনগুলো চালু।
 * কিছু সেভ না করা পর্যন্ত ডিফল্ট হিসেবে PDF-এর ৯টা মূল ক্যাটাগরি চালু থাকবে।
 */
if ( ! defined( 'MEDITAJ_VENDOR_CATS_LOADED' ) ) {
	define( 'MEDITAJ_VENDOR_CATS_LOADED', true );

	/* Admin-এর টিক দেওয়া ক্যাটাগরি (option-এ রাখা; না থাকলে ডিফল্ট ৯টা) */
	function meditaj_vendor_selected_cat_ids() {
		$saved = get_option( 'meditaj_vendor_allowed_cats', null );
		if ( ! is_array( $saved ) ) {
			// Medicines, Medical Devices, Medical Supplies & First Aid, Vitamins & Supplements,
			// Mother & Baby Care, Patient Care & Nursing, Personal Care & Hygiene,
			// Orthopedic & Rehabilitation, Home Healthcare Equipment
			$saved = array( 145, 146, 147, 148, 149, 150, 151, 186, 153 );
		}
		return array_values( array_unique( array_filter( array_map( 'intval', $saved ) ) ) );
	}

	/* টিক দেওয়া ক্যাটাগরি + তাদের সাবক্যাটাগরি + (সাবক্যাটাগরিতে টিক দিলে) তার উপরের ক্যাটাগরি */
	function meditaj_vendor_allowed_cat_ids() {
		static $ids = null;
		if ( null !== $ids ) {
			return $ids;
		}
		$ids = array();
		foreach ( meditaj_vendor_selected_cat_ids() as $id ) {
			$ids[]    = $id;
			$children = get_term_children( $id, 'product_cat' );
			if ( ! is_wp_error( $children ) && ! empty( $children ) ) {
				$ids = array_merge( $ids, $children );
			}
			$ancestors = get_ancestors( $id, 'product_cat', 'taxonomy' );
			if ( ! empty( $ancestors ) ) {
				$ids = array_merge( $ids, $ancestors );
			}
		}
		$ids = array_values( array_unique( array_map( 'intval', $ids ) ) );
		return $ids;
	}

	function meditaj_vendor_cats_in_wcfm_context() {
		if ( ! function_exists( 'wcfm_is_vendor' ) || ! wcfm_is_vendor() ) {
			return false;
		}
		if ( wp_doing_ajax() ) {
			$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';
			return ( 0 === strpos( $action, 'wcfm' ) );
		}
		return function_exists( 'is_wcfm_page' ) && is_wcfm_page();
	}

	/* ১) Vendor dashboard-এর ক্যাটাগরি তালিকায় শুধু অনুমোদিত ক্যাটাগরি */
	add_filter( 'get_terms', function ( $terms, $taxonomies, $args ) {
		if ( empty( $terms ) || ! is_array( $terms ) ) {
			return $terms;
		}
		if ( ! in_array( 'product_cat', (array) $taxonomies, true ) ) {
			return $terms;
		}
		$fields = isset( $args['fields'] ) ? $args['fields'] : 'all';
		if ( ! in_array( $fields, array( 'all', 'all_with_object_id' ), true ) ) {
			return $terms;
		}
		if ( ! meditaj_vendor_cats_in_wcfm_context() ) {
			return $terms;
		}
		$allowed = meditaj_vendor_allowed_cat_ids();
		return array_values(
			array_filter(
				$terms,
				function ( $term ) use ( $allowed ) {
					if ( ! ( $term instanceof WP_Term ) || 'product_cat' !== $term->taxonomy ) {
						return true;
					}
					return in_array( (int) $term->term_id, $allowed, true );
				}
			)
		);
	}, 20, 3 );

	/* ২) Save-এর সময়ও যাচাই: vendor অন্য কোনো ক্যাটাগরি পাঠালে সেটা বাদ যাবে */
	add_action( 'after_wcfm_products_manage_meta_save', function ( $product_id ) {
		if ( ! function_exists( 'wcfm_is_vendor' ) || ! wcfm_is_vendor() ) {
			return;
		}
		$current = wp_get_object_terms( $product_id, 'product_cat', array( 'fields' => 'ids' ) );
		if ( is_wp_error( $current ) || empty( $current ) ) {
			return;
		}
		$current = array_map( 'intval', $current );
		$keep    = array_values( array_intersect( $current, meditaj_vendor_allowed_cat_ids() ) );
		if ( count( $keep ) !== count( $current ) ) {
			wp_set_object_terms( $product_id, $keep, 'product_cat' );
		}
	}, 50 );

	/* ৩) Admin UI: Products → Categories-এ "Vendor-রা বাছতে পারবে" checkbox */
	$meditaj_vendor_desc = 'টিক দিলে WCFM vendor-রা পণ্য যোগ করার সময় এই ক্যাটাগরি আর এর সব সাবক্যাটাগরি দেখতে ও বাছতে পারবে।';

	add_action( 'product_cat_add_form_fields', function () use ( $meditaj_vendor_desc ) {
		echo '<div class="form-field term-meditaj-vendor-wrap">'
			. '<input type="hidden" name="meditaj_vendor_cat_field" value="1">'
			. '<label><input type="checkbox" name="meditaj_vendor_allowed" value="yes"> Vendor-রা এই ক্যাটাগরি বাছতে পারবে</label>'
			. '<p class="description">' . esc_html( $meditaj_vendor_desc ) . '</p>'
			. '</div>';
	}, 20 );

	add_action( 'product_cat_edit_form_fields', function ( $term ) use ( $meditaj_vendor_desc ) {
		$checked = in_array( (int) $term->term_id, meditaj_vendor_selected_cat_ids(), true ) ? ' checked' : '';
		echo '<tr class="form-field term-meditaj-vendor-wrap">'
			. '<th scope="row">Vendor অনুমতি</th>'
			. '<td><input type="hidden" name="meditaj_vendor_cat_field" value="1">'
			. '<label><input type="checkbox" name="meditaj_vendor_allowed" value="yes"' . $checked . '> Vendor-রা এই ক্যাটাগরি বাছতে পারবে</label>'
			. '<p class="description">' . esc_html( $meditaj_vendor_desc ) . '</p></td>'
			. '</tr>';
	}, 20 );

	$meditaj_vendor_save = function ( $term_id ) {
		if ( empty( $_POST['meditaj_vendor_cat_field'] ) || ! current_user_can( 'manage_product_terms' ) ) {
			return;
		}
		$ids = array_diff( meditaj_vendor_selected_cat_ids(), array( (int) $term_id ) );
		if ( isset( $_POST['meditaj_vendor_allowed'] ) && 'yes' === $_POST['meditaj_vendor_allowed'] ) {
			$ids[] = (int) $term_id;
		}
		update_option( 'meditaj_vendor_allowed_cats', array_values( array_unique( array_map( 'intval', $ids ) ) ), false );
	};
	add_action( 'created_product_cat', $meditaj_vendor_save );
	add_action( 'edited_product_cat', $meditaj_vendor_save );

	/* ক্যাটাগরি মুছে ফেললে তালিকা থেকেও বাদ */
	add_action( 'delete_product_cat', function ( $term_id ) {
		$saved = get_option( 'meditaj_vendor_allowed_cats', null );
		if ( is_array( $saved ) ) {
			update_option( 'meditaj_vendor_allowed_cats', array_values( array_diff( array_map( 'intval', $saved ), array( (int) $term_id ) ) ), false );
		}
	} );

	/* ক্যাটাগরি তালিকায় "Vendor" কলাম */
	add_filter( 'manage_edit-product_cat_columns', function ( $columns ) {
		$columns['meditaj_vendor'] = 'Vendor';
		return $columns;
	} );
	add_filter( 'manage_product_cat_custom_column', function ( $content, $column, $term_id ) {
		if ( 'meditaj_vendor' === $column ) {
			$content = in_array( (int) $term_id, meditaj_vendor_selected_cat_ids(), true )
				? '<span style="color:#2ECC71;font-weight:700" title="Vendor-রা বাছতে পারবে">✓</span>'
				: '<span style="color:#bbb">—</span>';
		}
		return $content;
	}, 10, 3 );
}