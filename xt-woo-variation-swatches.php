<?php
/**
 * XT Variation Swatches for WooCommerce
 *
 * @package     XT_Woo_Variation_Swatches
 * @author      XplodedThemes
 * @copyright   2018 XplodedThemes
 * @license     GPL-2.0+
 *
 * @wordpress-plugin
 * Plugin Name: XT Variation Swatches for WooCommerce
 * Plugin URI:  https://xplodedthemes.com/products/woo-variation-swatches/
 * Description: A WooCommerce extension that transforms variation dropdowns to beautiful color, image or label swatches. Image swatches will automatically be applied for variation color attributes that contains an image.
 * Version:     1.10.9
 * WC requires at least: 3.0.0
 * WC tested up to: 11.2.1
 * Author:      XplodedThemes
 * Author URI:  https://xplodedthemes.com
 * Text Domain: xt-woo-variation-swatches
 * Domain Path: /languages/
 * License:     GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 *
  */
 
// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

global $xt_woovs_plugin;

$market = '##XT_MARKET##';
$market = (strpos($market, 'XT_MARKET') !== false) ? 'freemius' : $market;
$market = (defined('XT_MARKET')) ? XT_MARKET : $market;

$xt_woovs_plugin = array(
    'version'       => '1.10.9',
    'name'          => 'Variation Swatches for WooCommerce',
    'menu_name'     => 'Variation Swatches',
	'url'          => 'https://xplodedthemes.com/products/woo-variation-swatches/',
	'icon'          => 'dashicons-image-filter',
    'slug'          => 'xt-woo-variation-swatches',
	'prefix'       => 'xt_woo_variation_swatches',
	'short_prefix' => 'xt_woovs',
    'market'        => $market,
    'markets'       => array(
	    'freemius' => array(
		    'id'            => 2908,
		    'key'           => 'pk_26b8433696e8731a0fa36371fecb6',
		    'url'           => 'https://xplodedthemes.com/products/woo-variation-swatches/',
		    'premium_slug'  => 'xt-woo-variation-swatches-pro',
		    'freemium_slug' => 'xt-woo-variation-swatches'
	    ),
        'envato' => array(
            'id' => 23358604,
            'url' => 'https://codecanyon.net/item/woocommerce-variation-swatches/23358604',
            'premium_slug'  => 'xt-woo-variation-swatches-pro',
            'last_version' => '1.7.2'
        )
    ),
	'dependencies' => array(
        array(
            'name'  => 'WooCommerce',
            'class' => 'WooCommerce',
            'slug'  => 'woocommerce'
        )
	),
    'conflicts' => array(
        array(
            'name'  => 'Variation Swatches for WooCommerce',
            'path'  => 'woo-variation-swatches/woo-variation-swatches.php',
        ),
        array(
            'name'  => 'Variation Swatches for WooCommerce - Pro',
            'path'  => 'woo-variation-swatches-pro/woo-variation-swatches-pro.php',
        )
    ),
    // XT Framework 3: the settings app, live preview, modules and Insights come from this schema. It keeps
    // every setting in the 1.9.x `xt_woovs` option (storage-compatible), so nothing is migrated. An older
    // (2.x) framework copy ignores both keys and runs the plugin exactly as before.
    'schema'        => __DIR__ . '/admin/settings-schema.php',
    // WordPress.org build = the free build: Freemius leaves out the premium-only includes/pro folder.
    'wporg'         => ! is_dir( __DIR__ . '/includes/pro' ),
    'file'          => __FILE__
);

if ( function_exists( 'xt_woo_variation_swatches' ) ) {

	xt_woo_variation_swatches()->access_manager()->set_basename( true, __FILE__ );

} else {

	/**
	 * Require XT Framework
	 *
	 * @since    1.0.0
	 */
	require_once plugin_dir_path( __FILE__ ) . 'xt-framework/start.php';

	/**
	 * Start the plugin once the XT Framework is loaded. Most builds load the framework as soon as
	 * start.php is included, so the plugin starts right away. WordPress.org builds load the newest
	 * bundled framework copy on plugins_loaded, and the plugin starts right after it.
	 *
	 * @since    1.10.3
	 */
	$xt_woovs_boot = static function () {

		if ( function_exists( 'xt_woo_variation_swatches' ) ) {
			// Another copy of this plugin started while this one waited for the framework.
			xt_woo_variation_swatches()->access_manager()->set_basename( false, __FILE__ );
			return;
		}

		if ( ! class_exists( 'XT_Framework' ) ) {
			return;
		}

		require_once plugin_dir_path( __FILE__ ) . 'class-core.php';

		/**
		 * Plugin instance.
		 *
		 * @return XT_Woo_Variation_Swatches
		 */
		function xt_woo_variation_swatches() {

			global $xt_woovs_plugin;

			return XT_Woo_Variation_Swatches::instance( $xt_woovs_plugin );
		}

		// Run Plugin.
		xt_woo_variation_swatches();
	};

	if ( class_exists( 'XT_Framework' ) ) {
		$xt_woovs_boot();
	} else {
		add_action( 'plugins_loaded', $xt_woovs_boot, -9999 );
	}

}
