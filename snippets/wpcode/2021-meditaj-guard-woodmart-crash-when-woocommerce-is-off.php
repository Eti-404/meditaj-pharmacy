// WPCode ID: 2021 | Title: Meditaj: Guard — Woodmart crash when WooCommerce is off | Status: publish
/**
 * Woodmart (inc/enqueue.php) init-এ wc_get_container() ডাকে, কিন্তু WooCommerce বন্ধ থাকলে
 * (যেমন আপডেটের সময়) ফাংশনটা থাকে না -> পুরো সাইটে "critical error", আর WooCommerce আবার চালুও করা যায় না।
 * WooCommerce লোড না থাকলে শুধু ঐ hook-টা সরিয়ে দিই। WooCommerce চালু থাকলে কিছুই বদলায় না।
 */
add_action( 'init', function () {
	if ( ! function_exists( 'wc_get_container' ) ) {
		remove_action( 'init', 'wooodmart_dequeue_woo_coming_soon_fonts', 500 );
	}
}, 1 );