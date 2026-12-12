// WPCode ID: 2001 | Title: Meditaj: Product page (Taj-style) — quantity row, stock & delivery line | Status: publish
/**
 * Meditaj Pharmacy — Taj-এর মতো Add to Cart অংশ:
 *   Quantity: [- 1 +]  In Stock
 *   🚚 Free delivery over ৳500   🔁 Easy replacement
 *   [ ADD TO CART — পুরো চওড়া ]
 * Short description-এর Features টেবিল Taj-এর মতো (বর্ডার ছাড়া, দুই কলাম)।
 * ছবির hover zoom আরও বড় (magnify 2x)।
 */
if ( ! defined( 'MEDITAJ_PDP_ROW_LOADED' ) ) {
	define( 'MEDITAJ_PDP_ROW_LOADED', true );

	/* Quantity-র পরে: stock লেখা + ডেলিভারি/রিপ্লেসমেন্ট সারি */
	add_action( 'woocommerce_after_add_to_cart_quantity', function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		global $product;
		if ( ! $product instanceof WC_Product ) {
			return;
		}
		$in   = $product->is_in_stock();
		$icon = function ( $name ) {
			return function_exists( 'meditaj_pdp_icon' ) ? meditaj_pdp_icon( $name ) : '';
		};
		echo '<span class="mdj-stock ' . ( $in ? 'is-in' : 'is-out' ) . '">' . esc_html( $in ? 'In Stock' : 'Out of Stock' ) . '</span>';
		echo '<div class="mdj-perks">'
			. '<span class="mdj-perk">' . $icon( 'truck' ) . 'Free delivery over ৳500</span>' // phpcs:ignore
			. '<span class="mdj-perk">' . $icon( 'refresh' ) . 'Easy replacement</span>' // phpcs:ignore
			. '</div>';
	} );

	/* Style + zoom — শুধু পণ্যের পেজে */
	add_action( 'wp_enqueue_scripts', function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		$css = '
.single-product .wd-single-add-cart form.cart:not(.variations_form),
.single-product .wd-single-add-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: center; gap: 14px 18px; }
.single-product .wd-single-add-cart form.cart .quantity { display: inline-flex; align-items: center; flex: 0 0 auto !important; width: auto !important; max-width: none; margin: 0; }
.single-product .wd-single-add-cart form.cart .quantity::before { content: "Quantity:"; margin-right: 12px; font-size: 15px; color: #5b6b7f; }
.single-product .wd-single-add-cart form.cart .single_add_to_cart_button { flex: 0 0 100%; width: 100%; min-height: 52px; margin: 0; font-size: 16px; }
.single-product .wd-single-add-cart p.stock.in-stock { display: none; }
.mdj-stock { flex: 0 0 auto; font-size: 16px; font-weight: 700; }
.mdj-stock.is-in { color: #2ECC71; }
.mdj-stock.is-out { color: #e74c3c; }
.mdj-perks { flex: 0 0 100%; display: flex; flex-wrap: wrap; gap: 10px 28px; padding: 14px 0 2px; border-top: 1px solid #e9eef4; font-size: 15px; color: #41505f; }
.mdj-perk { display: inline-flex; align-items: center; gap: 8px; }
.mdj-perk svg { width: 22px; height: 22px; color: #007BFF; }
.wd-sticky-btn .mdj-stock, .wd-sticky-btn .mdj-perks { display: none !important; }
.wd-sticky-btn form.cart .quantity::before { content: none !important; }
.wd-sticky-btn form.cart .single_add_to_cart_button { flex: initial; width: auto; min-height: 0; }

.single-product .woocommerce-product-details__short-description h3 { margin: 4px 0 12px; font-size: 20px; font-weight: 700; color: #12263f; }
.single-product .woocommerce-product-details__short-description table { width: 100%; margin: 0 0 6px; border: 0; }
.single-product .woocommerce-product-details__short-description table td,
.single-product .woocommerce-product-details__short-description table th { width: 50%; padding: 5px 0; border: 0; background: none; font-size: 15px; color: #41505f; text-align: left; }

.single-product .woocommerce-product-gallery .wd-show-product-gallery-wrap { inset-inline-start: auto; inset-inline-end: 15px; }
.single-product .woocommerce-product-gallery .woocommerce-product-gallery__image { cursor: zoom-in; }
';
		wp_register_style( 'meditaj-pdp-row', false, array(), '1.1' );
		wp_enqueue_style( 'meditaj-pdp-row' );
		wp_add_inline_style( 'meditaj-pdp-row', $css );

		/* Zoom আরও বড়: Woodmart নিজে zoom চালু করার পরে magnify 2 দিয়ে আবার চালু */
		$js = "(function($){if(!$||!$.fn)return;"
			. "function boost(){if(!$.fn.zoom)return;var o={touch:false,magnify:2};if('ontouchstart' in window){o.on='click';}"
			. "$('.woocommerce-product-gallery.image-action-zoom .woocommerce-product-gallery__image').each(function(){var el=$(this);el.trigger('zoom.destroy');el.zoom(o);});}"
			. "$(window).on('load',function(){setTimeout(boost,400);});"
			. "var w=document.querySelector('.woocommerce-product-gallery__wrapper:not(.quick-view-gallery)');"
			. "if(w){w.addEventListener('wdSlideChange',function(){setTimeout(boost,400);});}"
			. "})(window.jQuery);";
		wp_register_script( 'meditaj-pdp-zoom', false, array( 'jquery' ), '1.1', true );
		wp_enqueue_script( 'meditaj-pdp-zoom' );
		wp_add_inline_script( 'meditaj-pdp-zoom', $js );
	}, 60 );
}