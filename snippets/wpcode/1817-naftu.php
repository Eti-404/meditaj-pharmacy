// WPCode ID: 1817 | Title: NAFTU | Status: publish
/**
 * NAFTU — "Restricted Admin" role.
 * অপারেশনের কাজ পারবে (অর্ডার, প্রোডাক্ট, কুপন, পোস্ট/পেজ, মিডিয়া, কমেন্ট),
 * ডেভেলপারের কাজ পারবে না (প্লাগিন, থিম, সেটিংস, কোড, ফাইল, ইউজার, ইমপোর্ট/এক্সপোর্ট)।
 * Role শুধু একবার বানায়/আপডেট করে (নিচের $version বদলালে আবার) — প্রতি পেজ লোডে ডাটাবেসে লেখে না।
 */
if ( ! function_exists( 'eg_developer_caps' ) ) {
	function eg_developer_caps() {
		return array(
			// Plugins / themes / WordPress core
			'install_plugins', 'activate_plugins', 'delete_plugins', 'edit_plugins', 'update_plugins',
			'install_themes', 'switch_themes', 'delete_themes', 'edit_themes', 'update_themes',
			'update_core', 'install_languages', 'update_languages', 'edit_files',
			// Site settings, theme CSS/customizer, raw HTML/JS and unsafe uploads
			'manage_options', 'customize', 'edit_css', 'unfiltered_html', 'unfiltered_upload',
			// User management
			'list_users', 'create_users', 'add_users', 'edit_users', 'promote_users', 'delete_users', 'remove_users',
			// Data import/export & privacy tools
			'import', 'export', 'manage_privacy_options', 'export_others_personal_data', 'erase_others_personal_data',
			// Multisite (safety)
			'manage_network', 'manage_sites', 'manage_network_users', 'manage_network_plugins',
			'manage_network_themes', 'manage_network_options', 'delete_site',
		);
	}
}

add_action( 'init', function () {
	$version = '2';
	if ( get_option( 'eg_restricted_role_version' ) === $version && get_role( 'restricted_admin' ) ) {
		return;
	}

	$admin = get_role( 'administrator' );
	if ( ! $admin || empty( $admin->capabilities ) ) {
		return;
	}

	$caps = $admin->capabilities;
	foreach ( eg_developer_caps() as $cap ) {
		unset( $caps[ $cap ] );
	}

	// Role-টা নতুন করে বানানো (এই role-এর ইউজাররা role হারায় না, শুধু ক্ষমতা আপডেট হয়)
	remove_role( 'restricted_admin' );
	add_role( 'restricted_admin', 'Restricted Admin', $caps );

	update_option( 'eg_restricted_role_version', $version, false );
}, 20 );