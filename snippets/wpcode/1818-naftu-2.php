// WPCode ID: 1818 | Title: NAFTU 2 | Status: publish
/**
 * NAFTU 2 — Temporary Login ও "Restricted Admin" ইউজারদের লক।
 * অপারেশনের কাজ পারবে: অর্ডার দেখা/আপডেট, প্রোডাক্ট, কুপন, পোস্ট/পেজ, মিডিয়া, কমেন্ট।
 * ডেভেলপারের কাজ পারবে না: প্লাগিন/থিম, সাইট সেটিংস, কোড snippet, ফাইল ম্যানেজার, ইউজার,
 * ব্যাকআপ, সিকিউরিটি, ক্যাশ, SMTP, WooCommerce Settings/Status, Temporary Login তৈরি।
 * আসল Administrator-দের কিছুই বদলায় না।
 */
if ( ! function_exists( 'eg_is_restricted' ) ) {
	function eg_is_restricted( $user = null ) {
		$user = $user ? $user : wp_get_current_user();
		if ( ! $user || empty( $user->ID ) ) {
			return false;
		}
		return in_array( 'restricted_admin', (array) $user->roles, true )
			|| (bool) get_user_meta( $user->ID, '_wtlwp_expire', true );
	}
}

if ( ! function_exists( 'eg_developer_caps' ) ) {
	function eg_developer_caps() {
		return array(
			'install_plugins', 'activate_plugins', 'delete_plugins', 'edit_plugins', 'update_plugins',
			'install_themes', 'switch_themes', 'delete_themes', 'edit_themes', 'update_themes',
			'update_core', 'install_languages', 'update_languages', 'edit_files',
			'manage_options', 'customize', 'edit_css', 'unfiltered_html', 'unfiltered_upload',
			'list_users', 'create_users', 'add_users', 'edit_users', 'promote_users', 'delete_users', 'remove_users',
			'import', 'export', 'manage_privacy_options', 'export_others_personal_data', 'erase_others_personal_data',
			'manage_network', 'manage_sites', 'manage_network_users', 'manage_network_plugins',
			'manage_network_themes', 'manage_network_options', 'delete_site',
		);
	}
}

if ( ! function_exists( 'eg_blocked_needles' ) ) {
	/* পেজ/মেনু/AJAX-এর নামে এই শব্দ থাকলে বন্ধ */
	function eg_blocked_needles() {
		return array(
			'vibe', 'mcp', 'updraft', 'snippet', 'wpcode', 'adminer', 'role-editor', 'role editor',
			'file-manager', 'file_manager', 'file_folder_manager', 'wtlwp', 'temporary-login', 'temporary login',
			'wordfence', 'litespeed', 'wp-mail-smtp', 'wp_mail_smtp', 'hostinger',
			'wc-settings', 'wc-status', 'wc-addons',
		);
	}
}

if ( ! function_exists( 'eg_has_needle' ) ) {
	function eg_has_needle( $text ) {
		$text = strtolower( (string) $text );
		if ( '' === $text ) {
			return false;
		}
		foreach ( eg_blocked_needles() as $n ) {
			if ( false !== strpos( $text, $n ) ) {
				return true;
			}
		}
		return false;
	}
}

/* 1) ডেভেলপার ক্ষমতা কেটে দেওয়া — মেনু, পেজ, AJAX, REST সব জায়গায় কাজ করে */
add_filter( 'user_has_cap', function ( $allcaps, $caps, $args, $user ) {
	if ( ! eg_is_restricted( $user ) ) {
		return $allcaps;
	}
	foreach ( eg_developer_caps() as $cap ) {
		$allcaps[ $cap ] = false;
	}
	return $allcaps;
}, 999, 4 );

/* 2) সাইডবার মেনু + সাবমেনু লুকানো */
add_action( 'admin_menu', function () {
	if ( ! eg_is_restricted() ) {
		return;
	}
	global $menu, $submenu;
	remove_menu_page( 'plugins.php' );
	foreach ( (array) $menu as $item ) {
		$slug  = isset( $item[2] ) ? $item[2] : '';
		$title = isset( $item[0] ) ? wp_strip_all_tags( $item[0] ) : '';
		if ( eg_has_needle( $slug ) || eg_has_needle( $title ) ) {
			remove_menu_page( $slug );
		}
	}
	foreach ( (array) $submenu as $parent => $items ) {
		foreach ( (array) $items as $item ) {
			$slug  = isset( $item[2] ) ? $item[2] : '';
			$title = isset( $item[0] ) ? wp_strip_all_tags( $item[0] ) : '';
			if ( eg_has_needle( $slug ) || eg_has_needle( $title ) ) {
				remove_submenu_page( $parent, $slug );
			}
		}
	}
}, 9999 );

/* 3) উপরের admin bar থেকে লুকানো */
add_action( 'admin_bar_menu', function ( $bar ) {
	if ( ! eg_is_restricted() ) {
		return;
	}
	foreach ( (array) $bar->get_nodes() as $node ) {
		$hay = $node->id . ' ' . wp_strip_all_tags( (string) $node->title ) . ' ' . (string) $node->href;
		if ( eg_has_needle( $hay ) ) {
			$bar->remove_node( $node->id );
		}
	}
}, 9999 );

/* 4) সরাসরি URL ও AJAX দিয়ে ঢোকা বন্ধ */
add_action( 'admin_init', function () {
	if ( ! eg_is_restricted() ) {
		return;
	}
	$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
	if ( eg_has_needle( $page ) ) {
		wp_die( esc_html__( 'Access denied.' ), 403 );
	}
	if ( wp_doing_ajax() ) {
		$action = isset( $_REQUEST['action'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['action'] ) ) : '';
		if ( eg_has_needle( $action ) ) {
			wp_die( '0', 403 );
		}
	}
}, 1 );

/* 5) REST API দিয়ে ঢোকা বন্ধ */
add_filter( 'rest_pre_dispatch', function ( $result, $server, $request ) {
	if ( ! eg_is_restricted() ) {
		return $result;
	}
	$route   = strtolower( $request->get_route() );
	$blocked = array(
		'/wp/v2/plugins', '/wp/v2/themes', '/wp/v2/settings', '/wp/v2/global-styles',
		'/wp/v2/block-directory', '/code-snippets/', '/wpcode', '/wpvibe/', '/vibe', '/mcp',
		'/wordfence', '/litespeed', '/wp-mail-smtp', '/hostinger', '/updraft', '/wc/v3/settings',
		'/wc/v3/system_status', '/wc/v3/webhooks',
	);
	foreach ( $blocked as $prefix ) {
		if ( 0 === strpos( $route, $prefix ) ) {
			return new WP_Error( 'eg_forbidden', 'Access denied.', array( 'status' => 403 ) );
		}
	}
	if ( 0 === strpos( $route, '/wp/v2/users' ) && '/wp/v2/users/me' !== $route ) {
		return new WP_Error( 'eg_forbidden', 'Access denied.', array( 'status' => 403 ) );
	}
	return $result;
}, 10, 3 );