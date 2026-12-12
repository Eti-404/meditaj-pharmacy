// WPCode ID: 1998 | Title: Meditaj: Product page (Taj-style) — save badge, trust strip, tabs | Status: publish
/**
 * Meditaj Pharmacy — Single product page (taj.com.bd-এর মতো)
 *
 * Shortcodes (Woodmart single product layout-এ বসানো):
 *   [meditaj_you_save]          — দামের পাশে "You save 21% (৳600)"
 *   [meditaj_product_category]  — "Category: ..." লিংক
 *   [meditaj_trust_strip]       — ডেলিভারি / authentic / replacement — ৩ কলাম
 *
 * Product tabs (শুধু এই ৫টা, Taj-এর মতো): Product Details, Item Specifics, Shipping & Payment, FAQs, About Us
 * সব পণ্যে একই লেখাগুলো নিচের meditaj_pdp_text() ফাংশনে — এখান থেকেই বদলানো যাবে।
 */
if ( ! defined( 'MEDITAJ_PDP_LOADED' ) ) {
	define( 'MEDITAJ_PDP_LOADED', true );

	/* ---------- সব লেখা এক জায়গায় ---------- */
	function meditaj_pdp_text() {
		$phones = '<a href="tel:+8801743919799">01743919799</a> / <a href="tel:+8801575660275">01575660275</a>';
		return array(
			'phones'  => $phones,
			'trust'   => array(
				array(
					'icon'  => 'truck',
					'title' => 'Estimated delivery: <span class="mdj-deliv-date" data-min="1" data-max="4">1–4 working days</span>',
					'text'  => 'Inside Chattogram within 24 hours; outside Chattogram 2–4 working days.',
				),
				array(
					'icon'  => 'shield',
					'title' => '100% authentic medicines',
					'text'  => 'Sourced directly from authorized distributors and manufacturers.',
				),
				array(
					'icon'  => 'refresh',
					'title' => 'Easy replacement or refund',
					'text'  => 'Wrong, damaged or expired item? We\'ll replace it or refund you. Opened medicines can\'t be returned.',
				),
			),
			'reasons' => array(
				'Genuine medicines and health products from authorized sources',
				'Qualified pharmacists ready to guide you on medicines and dosage',
				'Free delivery on orders above ৳500',
				'Safe and easy payment with Cash on Delivery',
			),
			'confidence_intro' => 'Your health comes first. Every order is checked by our pharmacy team before dispatch, and our support team is here to answer your questions quickly. Call us: ' . $phones . '.',
			'confidence' => array(
				'<strong>Prescription check:</strong> Prescription medicines are dispensed only after a valid prescription is verified.',
				'<strong>Careful packaging:</strong> Products are sealed and packed to stay safe in transit.',
				'<strong>Hassle-free support:</strong> If anything is wrong with your order, contact us and we\'ll make it right.',
			),
			'shipping' => array(
				'<strong>Delivery:</strong> Inside Chattogram within 24 hours; outside Chattogram 2–4 working days. Delivery time 10 AM – 8 PM.',
				'<strong>Delivery charge:</strong> Free on orders above ৳500; a small charge applies below that and is shown at checkout.',
				'<strong>Payment:</strong> Cash on Delivery.',
				'<strong>Need help?</strong> Call us: ' . $phones . '.',
			),
			'faqs' => array(
				array( 'Do I need a prescription?', 'Yes, for prescription medicines. Upload it from the "Upload Prescription" box at the top of the page.' ),
				array( 'How long does delivery take?', 'Inside Chattogram within 24 hours; outside Chattogram 2–4 working days. Delivery time 10 AM – 8 PM.' ),
				array( 'Are your medicines genuine?', 'Yes, all medicines are sourced from authorized distributors and manufacturers.' ),
				array( 'Can I return a product?', 'Wrong, damaged or expired items are replaced or refunded. Opened medicines can\'t be returned.' ),
			),
			'about' => array(
				'At Meditaj Pharmacy, we provide a wide range of pharmaceutical products and health services. Located in Chittagong, Bangladesh, we serve our community with genuine medicines, expert consultation, and convenient delivery.',
				'<strong>Our Commitment to Quality Healthcare:</strong> We ensure all our products are authentic and sourced from authorized distributors. Our qualified pharmacists are available to provide expert advice on medications, dosages, and health management.',
				'<strong>Contact:</strong> ' . $phones . ' &middot; <a href="mailto:support@meditaj.com">support@meditaj.com</a>',
			),
		);
	}

	function meditaj_pdp_icon( $name ) {
		$paths = array(
			'truck'   => '<path d="M3 6h11v9H3z"/><path d="M14 9h4l3 3v3h-7z"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/>',
			'shield'  => '<path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
			'refresh' => '<path d="M20 11a8 8 0 0 0-14.3-4.9L4 8"/><path d="M4 4v4h4"/><path d="M4 13a8 8 0 0 0 14.3 4.9L20 16"/><path d="M20 20v-4h-4"/>',
		);
		if ( ! isset( $paths[ $name ] ) ) {
			return '';
		}
		$tag = 's' . 'vg';
		return '<' . $tag . ' viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</' . $tag . '>';
	}

	function meditaj_pdp_current_product() {
		global $product;
		if ( $product instanceof WC_Product ) {
			return $product;
		}
		$id = get_the_ID();
		return ( $id && 'product' === get_post_type( $id ) ) ? wc_get_product( $id ) : null;
	}

	/* ---------- [meditaj_you_save] ---------- */
	add_shortcode( 'meditaj_you_save', function () {
		$p = meditaj_pdp_current_product();
		if ( ! $p || ! $p->is_on_sale() ) {
			return '';
		}
		$regular = 0.0;
		$sale    = 0.0;
		if ( $p->is_type( 'variable' ) ) {
			foreach ( $p->get_children() as $vid ) {
				$v = wc_get_product( $vid );
				if ( ! $v || ! $v->is_on_sale() ) {
					continue;
				}
				$r = (float) $v->get_regular_price();
				$s = (float) $v->get_sale_price();
				if ( $r > 0 && ( $r - $s ) > ( $regular - $sale ) ) {
					$regular = $r;
					$sale    = $s;
				}
			}
		} else {
			$regular = (float) $p->get_regular_price();
			$sale    = (float) $p->get_sale_price();
		}
		if ( $regular <= 0 || $sale >= $regular ) {
			return '';
		}
		$diff = $regular - $sale;
		$pct  = (int) round( $diff / $regular * 100 );
		return '<span class="mdj-save">You save ' . esc_html( $pct ) . '% (' . wp_kses_post( wc_price( $diff ) ) . ')</span>';
	} );

	/* ---------- [meditaj_product_category] ---------- */
	add_shortcode( 'meditaj_product_category', function () {
		$p = meditaj_pdp_current_product();
		if ( ! $p ) {
			return '';
		}
		$list = wc_get_product_category_list( $p->get_id(), ', ' );
		if ( ! $list ) {
			return '';
		}
		return '<div class="mdj-cat"><span class="mdj-cat-label">Category:</span> ' . wp_kses_post( $list ) . '</div>';
	} );

	/* ---------- [meditaj_trust_strip] ---------- */
	add_shortcode( 'meditaj_trust_strip', function () {
		$t   = meditaj_pdp_text();
		$out = '<div class="mdj-trust">';
		foreach ( $t['trust'] as $item ) {
			$out .= '<div class="mdj-trust-item">'
				. '<span class="mdj-trust-icon">' . meditaj_pdp_icon( $item['icon'] ) . '</span>'
				. '<div><p class="mdj-trust-title">' . wp_kses_post( $item['title'] ) . '</p>'
				. '<p class="mdj-trust-text">' . wp_kses_post( $item['text'] ) . '</p></div>'
				. '</div>';
		}
		return $out . '</div>';
	} );

	/* ---------- Product tabs ---------- */
	function meditaj_pdp_list( $items, $class = 'mdj-check' ) {
		$out = '<ul class="' . esc_attr( $class ) . '">';
		foreach ( $items as $item ) {
			$out .= '<li>' . wp_kses_post( $item ) . '</li>';
		}
		return $out . '</ul>';
	}

	function meditaj_pdp_tab_details() {
		$p = meditaj_pdp_current_product();
		$t = meditaj_pdp_text();
		echo '<div class="mdj-tab mdj-details">';
		if ( $p && '' !== trim( (string) get_post_field( 'post_content', $p->get_id() ) ) ) {
			the_content();
		}
		echo '<h4 class="mdj-h">4 great reasons to buy from us:</h4>';
		echo meditaj_pdp_list( $t['reasons'] ); // phpcs:ignore
		echo '<h4 class="mdj-h">Buy with confidence:</h4>';
		echo '<p>' . wp_kses_post( $t['confidence_intro'] ) . '</p>';
		echo meditaj_pdp_list( $t['confidence'] ); // phpcs:ignore
		echo '</div>';
	}

	function meditaj_pdp_tab_specs() {
		$p = meditaj_pdp_current_product();
		echo '<div class="mdj-tab mdj-specs">';
		if ( $p && ( $p->has_attributes() || $p->has_weight() || $p->has_dimensions() ) ) {
			wc_display_product_attributes( $p );
		} else {
			echo '<p>No additional specifications for this product.</p>';
		}
		echo '</div>';
	}

	function meditaj_pdp_tab_shipping() {
		$t = meditaj_pdp_text();
		echo '<div class="mdj-tab">' . meditaj_pdp_list( $t['shipping'] ) . '</div>'; // phpcs:ignore
	}

	function meditaj_pdp_tab_faqs() {
		$t = meditaj_pdp_text();
		echo '<div class="mdj-tab mdj-faqs">';
		foreach ( $t['faqs'] as $faq ) {
			echo '<details class="mdj-faq"><summary>' . esc_html( $faq[0] ) . '</summary><p>' . wp_kses_post( $faq[1] ) . '</p></details>';
		}
		echo '</div>';
	}

	function meditaj_pdp_tab_about() {
		$t = meditaj_pdp_text();
		echo '<div class="mdj-tab mdj-about">';
		foreach ( $t['about'] as $para ) {
			echo '<p>' . wp_kses_post( $para ) . '</p>';
		}
		echo '</div>';
	}

	/* শুধু এই ৫টা ট্যাব — অন্য সব (WCFM-এর More Offers, Store Policies, Inquiries ইত্যাদি) বাদ। খুব দেরিতে চলে, যাতে সবার শেষে কাজ করে */
	add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
		if ( ! is_product() ) {
			return $tabs;
		}
		$reviews = isset( $tabs['reviews'] ) ? $tabs['reviews'] : null;
		$tabs    = array(
			'description'            => array( 'title' => 'Product Details', 'priority' => 10, 'callback' => 'meditaj_pdp_tab_details' ),
			'additional_information' => array( 'title' => 'Item Specifics', 'priority' => 20, 'callback' => 'meditaj_pdp_tab_specs' ),
			'meditaj_shipping'       => array( 'title' => 'Shipping & Payment', 'priority' => 30, 'callback' => 'meditaj_pdp_tab_shipping' ),
			'meditaj_faqs'           => array( 'title' => 'FAQs', 'priority' => 40, 'callback' => 'meditaj_pdp_tab_faqs' ),
			'meditaj_about'          => array( 'title' => 'About Us', 'priority' => 50, 'callback' => 'meditaj_pdp_tab_about' ),
		);
		// Reviews ট্যাব Woodmart widget-এর সেটিং দিয়ে বন্ধ থাকে; রিভিউ আলাদা "Customer Reviews" অংশে দেখায়
		if ( $reviews ) {
			$tabs['reviews'] = $reviews;
		}
		return $tabs;
	}, 99999 );

	/* ---------- ডেলিভারির তারিখ (ব্রাউজারে হিসাব — শুক্রবার বাদ) ---------- */
	add_action( 'wp_enqueue_scripts', function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		$js = "(function(){var els=document.querySelectorAll('.mdj-deliv-date');if(!els.length)return;"
			. "function add(n){var x=new Date(),c=0;while(n>c){x.setDate(x.getDate()+1);if(x.getDay()!==5)c++;}return x;}"
			. "var f={weekday:'short',month:'short',day:'numeric'};"
			. "els.forEach(function(el){var a=add(parseInt(el.getAttribute('data-min'),10)||1),b=add(parseInt(el.getAttribute('data-max'),10)||4);"
			. "el.textContent=a.toLocaleDateString('en-US',f)+' – '+b.toLocaleDateString('en-US',f);});})();";
		wp_register_script( 'meditaj-pdp', false, array(), '1.0', true );
		wp_enqueue_script( 'meditaj-pdp' );
		wp_add_inline_script( 'meditaj-pdp', $js );
	}, 50 );
}