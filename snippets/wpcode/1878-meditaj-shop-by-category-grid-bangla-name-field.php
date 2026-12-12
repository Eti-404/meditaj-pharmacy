// WPCode ID: 1878 | Title: Meditaj: Shop by Category grid + Bangla name field | Status: publish
/**
 * Meditaj Pharmacy — Shop by Category (Dynamic Grid)
 *
 * Shortcode: [meditaj_shop_by_category]
 *   exclude  = Comma-separated product_cat term IDs to hide (legacy demo / non-home terms)
 *   title    = Top banner heading
 *   subtitle = Top banner subtitle
 *   banner   = yes/no (show top Meditaj Health Bd. banner + arrow)
 *
 * Future top-level categories (parent = 0) added under Products → Categories
 * appear automatically without editing this snippet or the homepage.
 */

if ( ! defined( 'MEDITAJ_SBC_LOADED' ) ) {
	define( 'MEDITAJ_SBC_LOADED', true );

	/* ---------- Shortcode ---------- */
	add_shortcode( 'meditaj_shop_by_category', function ( $atts ) {
		static $css_printed = false;

		$atts = shortcode_atts(
			array(
				'exclude'  => '18,26,28,36,37,39,49,54,106,152,194,201',
				'title'    => 'Meditaj Health Bd.',
				'subtitle' => 'Online Pharmacy & Healthcare Store',
				'banner'   => 'yes',
			),
			$atts,
			'meditaj_shop_by_category'
		);

		if ( ! taxonomy_exists( 'product_cat' ) ) {
			return '';
		}

		$exclude_ids = array_filter( array_map( 'absint', explode( ',', (string) $atts['exclude'] ) ) );

		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => false,
				'exclude'    => $exclude_ids,
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return '';
		}

		/* Preserve exact 1–9 display order while supporting WC drag-order and automatic sorting for future categories */
		$core_order = array_flip( array( 145, 146, 147, 148, 149, 150, 151, 186, 153 ) );

		usort(
			$terms,
			function ( $a, $b ) use ( $core_order ) {
				$ord_a = (int) get_term_meta( $a->term_id, 'order', true );
				$ord_b = (int) get_term_meta( $b->term_id, 'order', true );
				if ( $ord_a !== $ord_b ) {
					return $ord_a <=> $ord_b;
				}
				$pos_a = isset( $core_order[ $a->term_id ] ) ? $core_order[ $a->term_id ] : 9999;
				$pos_b = isset( $core_order[ $b->term_id ] ) ? $core_order[ $b->term_id ] : 9999;
				if ( $pos_a !== $pos_b ) {
					return $pos_a <=> $pos_b;
				}
				return $a->term_id <=> $b->term_id;
			}
		);

		$heart_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="#1570d6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="34" height="34" aria-hidden="true"><path d="M12 21s-7-4.35-9.33-8.36C.7 9.28 2.4 5 6.5 5c2.24 0 3.9 1.24 4.8 2.5C12.2 6.24 13.86 5 16.1 5c4.1 0 5.8 4.28 3.83 7.64C19 16.65 12 21 12 21z"/><path d="M7.5 12h2.2l1.2-2.2 2 4.4 1.3-2.2h2.3"/></svg>';
		$fallback_cat_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="#1570d6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="32" height="32" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>';

		$cards = '';
		foreach ( $terms as $term ) {
			$link = get_term_link( $term );
			if ( is_wp_error( $link ) ) {
				continue;
			}

			$icon     = get_term_meta( $term->term_id, 'category_icon', true );
			$icon_url = ( is_array( $icon ) && ! empty( $icon['url'] ) ) ? $icon['url'] : '';

			$cards .= '<a class="msbc-card" href="' . esc_url( $link ) . '">';
			$cards .= '<span class="msbc-icon">';
			if ( $icon_url ) {
				$cards .= '<img src="' . esc_url( $icon_url ) . '" alt="" width="34" height="34" loading="lazy" decoding="async" aria-hidden="true">';
			} else {
				$cards .= $fallback_cat_svg;
			}
			$cards .= '</span>';
			$cards .= '<span class="msbc-en">' . esc_html( $term->name ) . '</span>';
			$cards .= '</a>';
		}

		if ( '' === $cards ) {
			return '';
		}

		$out = '';
		if ( ! $css_printed ) {
			$css_printed = true;
			$out        .= '<style id="meditaj-sbc-css">'
				. '.msbc{--msbc-blue:#1570d6;--msbc-navy:#102a43;--msbc-sub:#486581;--msbc-border:#e2ebf4;--msbc-bg:#ffffff;width:100%;background:var(--msbc-bg);border:1px solid var(--msbc-border);border-radius:20px;padding:20px;box-sizing:border-box;box-shadow:0 4px 20px rgba(16,42,67,.04)}'
				. '.msbc .msbc-hero{background:linear-gradient(180deg,#e8f2fc 0%,#eff6fe 100%);border-radius:14px;padding:24px 18px;text-align:center}'
				. '.msbc .msbc-hero-icon{display:inline-flex;align-items:center;justify-content:center;margin-bottom:8px}'
				. '.msbc .msbc-hero-title{margin:0 0 6px;font-size:28px;line-height:1.25;font-weight:700;color:var(--msbc-navy)}'
				. '.msbc .msbc-hero-sub{margin:0;font-size:15px;line-height:1.45;color:var(--msbc-sub)}'
				. '.msbc .msbc-arrow{text-align:center;font-size:18px;line-height:1;color:var(--msbc-sub);margin:14px 0}'
				. '.msbc .msbc-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px}'
				. '.msbc .msbc-card{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;min-height:126px;padding:18px 12px;background:#ffffff;border:1px solid #e5edf5;border-radius:14px;text-align:center;color:inherit;text-decoration:none!important;box-shadow:0 2px 8px rgba(16,42,67,.03);transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease}'
				. '.msbc .msbc-card:hover,.msbc .msbc-card:focus-visible{transform:translateY(-3px);border-color:var(--msbc-blue);box-shadow:0 10px 22px rgba(21,112,214,.11)}'
				. '.msbc .msbc-card:focus-visible{outline:2px solid var(--msbc-blue);outline-offset:2px}'
				. '.msbc .msbc-icon{display:flex;align-items:center;justify-content:center;width:40px;height:40px;margin:0;border:0;background:transparent;box-shadow:none}'
				. '.msbc .msbc-icon img,.msbc .msbc-icon svg{width:34px;height:34px;object-fit:contain}'
				. '.msbc .msbc-en{font-size:14px;line-height:1.35;font-weight:700;color:var(--msbc-navy);transition:color .2s ease;word-break:break-word}'
				. '.msbc .msbc-card:hover .msbc-en{color:var(--msbc-blue)}'
				. '@media (max-width:1024px){.msbc .msbc-grid{grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}.msbc .msbc-hero-title{font-size:24px}}'
				. '@media (max-width:640px){.msbc{padding:12px;border-radius:16px}.msbc .msbc-hero{padding:18px 12px}.msbc .msbc-hero-title{font-size:20px}.msbc .msbc-hero-sub{font-size:13px}.msbc .msbc-arrow{margin:10px 0}.msbc .msbc-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}.msbc .msbc-card{min-height:98px;padding:12px 6px;border-radius:12px;gap:7px}.msbc .msbc-icon{width:32px;height:32px}.msbc .msbc-icon img,.msbc .msbc-icon svg{width:28px;height:28px}.msbc .msbc-en{font-size:12px;line-height:1.25}}'
				. '</style>';
		}

		$out .= '<section class="msbc" aria-label="' . esc_attr( $atts['title'] ) . '">';
		if ( 'no' !== strtolower( (string) $atts['banner'] ) ) {
			$out .= '<div class="msbc-hero">';
			$out .= '<div class="msbc-hero-icon">' . $heart_svg . '</div>';
			$out .= '<h2 class="msbc-hero-title">' . esc_html( $atts['title'] ) . '</h2>';
			if ( '' !== $atts['subtitle'] ) {
				$out .= '<p class="msbc-hero-sub">' . esc_html( $atts['subtitle'] ) . '</p>';
			}
			$out .= '</div>';
			$out .= '<div class="msbc-arrow" aria-hidden="true">&darr;</div>';
		}
		$out .= '<div class="msbc-grid">' . $cards . '</div></section>';

		return $out;
	} );

	/* ---------- Admin: "বাংলা নাম" field on Products → Categories ---------- */
	add_action( 'product_cat_add_form_fields', function () {
		echo '<div class="form-field term-meditaj-bn-wrap">'
			. '<label for="meditaj_bn_name">বাংলা নাম</label>'
			. '<input type="text" name="meditaj_bn_name" id="meditaj_bn_name" value="">'
			. '<p class="description">Shop by Category কার্ডে ইংরেজি নামের নিচে দেখাবে।</p>'
			. '</div>';
	} );

	add_action( 'product_cat_edit_form_fields', function ( $term ) {
		$val = get_term_meta( $term->term_id, 'meditaj_bn_name', true );
		echo '<tr class="form-field term-meditaj-bn-wrap">'
			. '<th scope="row"><label for="meditaj_bn_name">বাংলা নাম</label></th>'
			. '<td><input type="text" name="meditaj_bn_name" id="meditaj_bn_name" value="' . esc_attr( $val ) . '">'
			. '<p class="description">Shop by Category কার্ডে ইংরেজি নামের নিচে দেখাবে।</p></td>'
			. '</tr>';
	} );

	$meditaj_sbc_save = function ( $term_id ) {
		if ( ! isset( $_POST['meditaj_bn_name'] ) || ! current_user_can( 'manage_product_terms' ) ) {
			return;
		}
		update_term_meta( $term_id, 'meditaj_bn_name', sanitize_text_field( wp_unslash( $_POST['meditaj_bn_name'] ) ) );
	};
	add_action( 'created_product_cat', $meditaj_sbc_save );
	add_action( 'edited_product_cat', $meditaj_sbc_save );
}