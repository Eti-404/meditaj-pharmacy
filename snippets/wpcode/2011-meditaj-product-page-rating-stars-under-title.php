// WPCode ID: 2011 | Title: Meditaj: Product page — rating stars under title | Status: publish
/**
 * [meditaj_rating_stars] — প্রোডাক্ট টাইটেলের নিচে সবসময় ৫টা স্টার দেখায় (রিভিউ ০ হলেও),
 * সাথে রিভিউ সংখ্যা; ক্লিক করলে Customer Reviews অংশে যায়।
 */
function meditaj_rating_stars_html() {
	global $product;
	$p = ( $product instanceof WC_Product ) ? $product : wc_get_product( get_the_ID() );
	if ( ! $p || 'yes' !== get_option( 'woocommerce_enable_review_rating' ) ) {
		return '';
	}

	$avg   = (float) $p->get_average_rating();
	$count = (int) $p->get_review_count();
	$pct   = max( 0, min( 100, ( $avg / 5 ) * 100 ) );
	$label = $count ? sprintf( _n( '%s Review', '%s Reviews', $count, 'woocommerce' ), $count ) : 'No reviews yet';

	static $css_done = false;
	$out = '';
	if ( ! $css_done ) {
		$css_done = true;
		$out     .= '<style>
.mdj-rating{margin:2px 0 14px}
.mdj-rating__link{display:inline-flex;align-items:center;gap:8px;color:#5b6b7f !important;font-size:14px;text-decoration:none !important}
.mdj-rating__link:hover .mdj-rating__count{color:#007BFF}
.mdj-stars{position:relative;display:inline-block;font-size:19px;line-height:1;letter-spacing:2px;font-family:Arial,sans-serif}
.mdj-stars::before{content:"\2605\2605\2605\2605\2605";color:#d5dce6}
.mdj-stars__fill{position:absolute;top:0;left:0;height:100%;overflow:hidden;white-space:nowrap;color:#FFB400}
.mdj-stars__fill::before{content:"\2605\2605\2605\2605\2605"}
</style>';
	}

	$out .= '<div class="mdj-rating"><a class="mdj-rating__link" href="#reviews" aria-label="' . esc_attr( sprintf( 'Rated %s out of 5', number_format( $avg, 1 ) ) ) . '">'
		. '<span class="mdj-stars" aria-hidden="true"><span class="mdj-stars__fill" style="width:' . esc_attr( $pct ) . '%"></span></span>'
		. '<span class="mdj-rating__count">(' . esc_html( $label ) . ')</span></a></div>';

	return $out;
}
add_shortcode( 'meditaj_rating_stars', 'meditaj_rating_stars_html' );

/* লেআউটের Woodmart "Product rating" উইজেটের জায়গায় আমাদের স্টার দেখানো (রিভিউ ০ হলে Woodmart কিছুই দেখায় না) */
add_action( 'elementor/widget/before_render_content', function ( $widget ) {
	if ( 'wd_single_product_rating' === $widget->get_name() && is_product() ) {
		echo meditaj_rating_stars_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	}
} );
add_filter( 'elementor/widget/render_content', function ( $content, $widget ) {
	if ( 'wd_single_product_rating' === $widget->get_name() && is_product() ) {
		return ''; // Woodmart-এর নিজের স্টার বাদ, যাতে দুইবার না আসে।
	}
	return $content;
}, 10, 2 );