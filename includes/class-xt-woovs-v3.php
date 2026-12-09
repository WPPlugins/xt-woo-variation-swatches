<?php
/**
 * XT Framework 3 parts of Variation Swatches: the settings app's live preview, Insights.
 *
 * Loaded only when the running framework copy is 3.0.0.22 or newer. Everything else (storefront,
 * Customizer, saved settings) is the 1.9.x code path, unchanged: the schema reads and writes the
 * same `xt_woovs` option (storage-compatible mode).
 *
 * @package XT_Woo_Variation_Swatches
 */

defined( 'ABSPATH' ) || exit;

/**
 * Framework 3 glue.
 */
class XT_Woo_Variation_Swatches_V3 {

	const SLUG = 'xt-woo-variation-swatches';

	/**
	 * Query argument of preview frames that keeps colour swatches as colours (preview_keeps_colours()).
	 */
	const PREVIEW_QUERY = 'xt_woovs_preview_swatches';

	/**
	 * Core.
	 *
	 * @var XT_Woo_Variation_Swatches
	 */
	protected $core;

	/**
	 * Constructor.
	 *
	 * @param XT_Woo_Variation_Swatches $core Core.
	 */
	public function __construct( $core ) {

		$this->core = $core;

		// Old settings screens (owner, 2026-11-20): the Customizer panel is no longer shown; its links and
		// the plugin row lead to the settings app. Xirki still registers the fields, so the storefront CSS
		// is unchanged, and the stored option stays the one source (nothing migrated or deleted).
		add_action( 'customize_register', array( $this, 'customizer_moved' ), 100000 );
		add_action( 'load-customize.php', array( $this, 'redirect_customizer_links' ) );
		add_filter( $core->plugin_prefix( 'admin_tabs' ), array( $this, 'admin_tabs' ), 999 );

		// Colours picked from the theme palette in the settings app reach the 1.9.x CSS as theme variables.
		\XTFW\Settings\Legacy_Reads::resolve_presets( 'xt_woovs' );

		// Live preview: the product page state opens a variable product of the store.
		add_filter( 'xtfw_preview_url', array( $this, 'preview_url' ), 10, 2 );
		add_action( 'wp_footer', array( $this, 'preview_states_script' ), 100 );

		// Pro builds: Insights on variations added to the cart from grid swatches (includes/pro).
		if ( file_exists( dirname( __DIR__ ) . '/includes/pro/class-xt-woovs-pro-insights.php' ) ) {
			require_once dirname( __DIR__ ) . '/includes/pro/class-xt-woovs-pro-insights.php';
			new XT_Woo_Variation_Swatches_Pro_Insights( $this );
		}
	}

	/**
	 * Is a module on (true while the framework has no module registry, e.g. on an older copy).
	 *
	 * @param string $id Module id.
	 * @return bool
	 */
	public function module_on( $id ) {
		$modules = $this->core->modules_v3();
		return ! $modules || $modules->is_on( $id );
	}

	/**
	 * Preview references of the schema's states.
	 *
	 * - `xt-woovs-variable-product`: a variable product showing the most swatch kinds (a colour or image
	 *   attribute and at least one more attribute), else the newest variable product.
	 * - `xt-woovs-image-product`: a variable product with image swatches (not colours turned into images).
	 * - `xt-woovs-colour-product` / `xt-woovs-shop-colours`: that product / the shop with colour swatches
	 *   kept as colours (not switched to variation images), so the colour swatch settings can be seen.
	 *
	 * @param string $url URL resolved so far.
	 * @param string $ref Reference.
	 * @return string
	 */
	public function preview_url( $url, $ref ) {

		if ( 'xt-woovs-shop-colours' === $ref ) {
			$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '';
			return $shop ? add_query_arg( self::PREVIEW_QUERY, 'colours', $shop ) : $url;
		}

		if ( ! in_array( $ref, array( 'xt-woovs-variable-product', 'xt-woovs-colour-product', 'xt-woovs-image-product' ), true ) || ! function_exists( 'wc_get_products' ) ) {
			return $url;
		}

		$id = 'xt-woovs-image-product' === $ref ? $this->preview_image_product_id() : $this->preview_product_id();

		if ( ! $id ) {
			return $url;
		}

		$link = (string) get_permalink( $id );

		return 'xt-woovs-colour-product' === $ref ? add_query_arg( self::PREVIEW_QUERY, 'colours', $link ) : $link;
	}

	/**
	 * The variable product the preview opens: the newest one with a colour or image attribute and at least
	 * one more attribute (colour, image and label swatches together), else the newest variable product.
	 *
	 * @return int Product id, 0 when the store has none.
	 */
	protected function preview_product_id() {

		$ids = wc_get_products(
			array(
				'type'   => 'variable',
				'status' => 'publish',
				'limit'  => 30,
				'return' => 'ids',
			)
		);

		foreach ( $ids as $id ) {
			$product = wc_get_product( $id );
			$names   = $product ? array_keys( $product->get_variation_attributes() ) : array();

			if ( count( $names ) < 2 ) {
				continue;
			}

			foreach ( $names as $name ) {
				$attribute = taxonomy_exists( $name ) && function_exists( 'wc_attribute_taxonomy_id_by_name' ) ? wc_get_attribute( wc_attribute_taxonomy_id_by_name( $name ) ) : null;
				if ( $attribute && in_array( $attribute->type, array( 'color', 'image' ), true ) ) {
					return (int) $id;
				}
			}
		}

		return $ids ? (int) $ids[0] : 0;
	}

	/**
	 * The variable product with image swatches the preview opens for image swatch settings: the newest one
	 * with an image attribute (attribute type or the product's own swatch options), else the usual product.
	 *
	 * @return int Product id, 0 when the store has none.
	 */
	protected function preview_image_product_id() {

		$ids = wc_get_products(
			array(
				'type'   => 'variable',
				'status' => 'publish',
				'limit'  => 30,
				'return' => 'ids',
			)
		);

		foreach ( $ids as $id ) {
			$product = wc_get_product( $id );

			if ( ! $product ) {
				continue;
			}

			foreach ( (array) $product->get_meta( '_xt_woovs_swatch_type_options', true ) as $options ) {
				if ( is_array( $options ) && isset( $options['type'] ) && in_array( $options['type'], array( 'image', 'product_image' ), true ) ) {
					return (int) $id;
				}
			}

			foreach ( array_keys( $product->get_variation_attributes() ) as $name ) {
				$attribute = taxonomy_exists( $name ) && function_exists( 'wc_attribute_taxonomy_id_by_name' ) ? wc_get_attribute( wc_attribute_taxonomy_id_by_name( $name ) ) : null;
				if ( $attribute && 'image' === $attribute->type ) {
					return (int) $id;
				}
			}
		}

		return $this->preview_product_id();
	}

	/**
	 * In a preview frame opened on a `colours` state: colour swatches stay colours instead of switching to
	 * the variation images (the "convert to image swatch" setting), so their own settings show.
	 *
	 * @return bool
	 */
	public static function preview_keeps_colours() {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display switch, only inside a verified preview frame.
		return isset( $_GET[ self::PREVIEW_QUERY ] ) && 'colours' === $_GET[ self::PREVIEW_QUERY ] && class_exists( '\XTFW\Preview\Preview' ) && \XTFW\Preview\Preview::is_active( self::SLUG );
	}

	/**
	 * Preview state actions (window.xtWoovsPreview): a chosen swatch, a hovered swatch and an open tooltip
	 * on the product page or in the grid, and an open swatches modal or drawer in the grid, so settings
	 * that only show while shopping can be seen. Printed in preview frames only.
	 */
	public function preview_states_script() {

		if ( ! class_exists( '\XTFW\Preview\Preview' ) || ! \XTFW\Preview\Preview::is_active( self::SLUG ) || ! function_exists( 'wp_print_inline_script_tag' ) ) {
			return;
		}

		wp_print_inline_script_tag( (string) file_get_contents( __DIR__ . '/preview-states.js' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local plugin file.
	}

	/**
	 * Customizer config ids whose panels, sections and controls belong to this plugin.
	 *
	 * @return string[]
	 */
	protected function customizer_ids() {
		return array_filter( array( $this->core->customizer() ? $this->core->customizer()->config_id() : '' ) );
	}

	/**
	 * Does a Customizer panel, section or control id belong to this plugin.
	 *
	 * @param string $id Id.
	 * @return string The 2.x section key ('' for the panel itself), or null when not ours.
	 */
	protected function own_customizer_id( $id ) {
		foreach ( $this->customizer_ids() as $config ) {
			if ( $id === $config ) {
				return '';
			}
			if ( 0 === strpos( (string) $id, $config . '-' ) ) {
				return (string) substr( $id, strlen( $config ) + 1 );
			}
		}
		return null;
	}

	/**
	 * Settings app URL, optionally at a section.
	 *
	 * @param string $section Section id.
	 * @return string
	 */
	public function settings_url( $section = '' ) {
		$url = admin_url( 'admin.php?page=' . rawurlencode( $this->core->v3()->plugin()->menu_slug() ) );
		return '' !== $section ? $url . '#/settings/' . rawurlencode( $section ) : $url;
	}

	/**
	 * Customizer: drop the plugin's panel, sections and controls; one section says where the settings went.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer.
	 */
	public function customizer_moved( $wp_customize ) {

		foreach ( $wp_customize->controls() as $control ) {
			if ( null !== $this->own_customizer_id( $control->section ) ) {
				$wp_customize->remove_control( $control->id );
			}
		}
		foreach ( $wp_customize->sections() as $section ) {
			if ( null !== $this->own_customizer_id( $section->id ) || null !== $this->own_customizer_id( (string) $section->panel ) ) {
				$wp_customize->remove_section( $section->id );
			}
		}
		foreach ( $wp_customize->panels() as $panel ) {
			if ( null !== $this->own_customizer_id( $panel->id ) ) {
				$wp_customize->remove_panel( $panel->id );
			}
		}

		$id   = self::SLUG . '-moved';
		$name = $this->core->plugin_menu_name();
		$url  = $this->settings_url();

		$wp_customize->add_section(
			$id,
			array(
				'title'    => 'XT ' . $name,
				'priority' => 200,
			)
		);

		$wp_customize->add_control(
			new class( $wp_customize, $id, array( 'section' => $id, 'settings' => array() ), $name, $url ) extends WP_Customize_Control {
				public $type = 'xt-settings-moved';
				protected $xt_name;
				protected $xt_url;
				public function __construct( $manager, $id, $args, $name = '', $url = '' ) {
					parent::__construct( $manager, $id, $args );
					$this->xt_name = $name;
					$this->xt_url  = $url;
				}
				protected function render_content() {
					/* translators: %s: plugin name, e.g. Floating Cart */
					echo '<p>' . esc_html( sprintf( __( 'Settings have moved to XT → %s.', 'xt-woo-variation-swatches' ), $this->xt_name ) ) . '</p>';
					echo '<p><a class="button button-primary" target="_top" href="' . esc_url( $this->xt_url ) . '">' . esc_html__( 'Open the settings', 'xt-woo-variation-swatches' ) . '</a></p>';
				}
			}
		);
	}

	/**
	 * Links to the old Customizer panel or sections (bookmarks, XT dashboard, docs) open the settings app.
	 */
	public function redirect_customizer_links() {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only routing.
		$focus = isset( $_GET['autofocus'] ) && is_array( $_GET['autofocus'] ) ? map_deep( wp_unslash( $_GET['autofocus'] ), 'sanitize_text_field' ) : array();

		foreach ( array( 'section', 'panel', 'control' ) as $type ) {
			if ( empty( $focus[ $type ] ) || ! is_string( $focus[ $type ] ) ) {
				continue;
			}
			$key = $this->own_customizer_id( $focus[ $type ] );
			if ( null !== $key ) {
				wp_safe_redirect( $this->settings_url( 'section' === $type ? $key : '' ) );
				exit;
			}
		}
	}

	/**
	 * Plugin tabs: the "Customize" tab and plugin row link become "Settings", opening the settings app.
	 *
	 * @param array $tabs Tabs.
	 * @return array
	 */
	public function admin_tabs( $tabs ) {

		foreach ( $tabs as $i => $tab ) {
			if ( isset( $tab['id'] ) && 'customizer' === $tab['id'] ) {
				$tabs[ $i ]['title']       = __( 'Settings', 'xt-woo-variation-swatches' );
				$tabs[ $i ]['redirect']    = $this->settings_url();
				$tabs[ $i ]['action_link'] = array(
					'url'   => $this->settings_url(),
					'title' => __( 'Settings', 'xt-woo-variation-swatches' ),
				);
			}
		}

		return $tabs;
	}
}
