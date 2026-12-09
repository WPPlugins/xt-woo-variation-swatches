<?php
/**
 * Variation Swatches on the XT Framework 3 product and term panel.
 *
 * - Attribute terms (Products → Attributes → Configure terms, for colour, image and label attributes):
 *   the swatch colour or image, on the term add and edit forms.
 * - Pro builds add their panel fields from includes/pro.
 *
 * Drawn by the framework's panel (schema `product_panel`, settings-schema.php); this class declares the
 * fields for the screen being shown and reads and writes the values where 1.9.x keeps them (term meta
 * `color` and `image`). Nothing is migrated.
 *
 * @package XT_Woo_Variation_Swatches
 */

defined( 'ABSPATH' ) || exit;

/**
 * Product and term panel glue.
 */
class XT_Woo_Variation_Swatches_V3_Panels {

	const SLUG = 'xt-woo-variation-swatches';

	const REST_NS = 'xt-woovs/v1';

	const PRODUCT_META = '_xt_woovs_swatch_type_options';

	const FIELD_TYPE = 'xt-woovs-product-swatches';

	/**
	 * Hooks (admin and REST only).
	 */
	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'term_list_hooks' ) );

		// Pro builds: tooltips and the product tab (includes/pro, not in the free build).
		if ( file_exists( dirname( __DIR__ ) . '/includes/pro/class-xt-woovs-pro-panels.php' ) ) {
			require_once dirname( __DIR__ ) . '/includes/pro/class-xt-woovs-pro-panels.php';
			XT_Woo_Variation_Swatches_Pro_Panels::init();
		}
	}

	/**
	 * Swatch kinds of the store's attributes: `pa_<name>` → color|image|label (other attributes left out).
	 *
	 * @return string[]
	 */
	public static function taxonomy_kinds() {

		$kinds = array();

		if ( ! function_exists( 'wc_get_attribute_taxonomies' ) || ! function_exists( 'wc_attribute_taxonomy_name' ) ) {
			return $kinds;
		}

		foreach ( wc_get_attribute_taxonomies() as $attribute ) {
			if ( in_array( $attribute->attribute_type, array( 'color', 'image', 'label' ), true ) ) {
				$kinds[ wc_attribute_taxonomy_name( $attribute->attribute_name ) ] = $attribute->attribute_type;
			}
		}

		return $kinds;
	}

	/**
	 * The schema's `product_panel`: each field says where it shows (`objects`, framework 3.0.0.36):
	 * the swatch colour on colour attribute terms and the image on image attribute terms. Pro adds the
	 * tooltip fields and the per-product editor (includes/pro/settings-schema.php).
	 *
	 * @return array
	 */
	public static function panel() {

		$kinds = self::taxonomy_kinds();

		return array(
			'title'      => __( 'Variation Swatches', 'xt-woo-variation-swatches' ),
			'fields'     => self::term_fields( $kinds ),
			'post_types' => array(),
			'taxonomies' => array_keys( $kinds ),
			'load'       => array( __CLASS__, 'load' ),
			'save'       => array( __CLASS__, 'save' ),
		);
	}

	/**
	 * Fields of attribute terms.
	 *
	 * @param string[] $kinds Swatch kind by attribute taxonomy.
	 * @return array[]
	 */
	public static function term_fields( array $kinds ) {

		$of = function ( $kind ) use ( $kinds ) {
			return array_keys(
				array_filter(
					$kinds,
					function ( $k ) use ( $kind ) {
						return $k === $kind;
					}
				)
			);
		};

		$fields = array();

		if ( $of( 'color' ) ) {
			$fields[] = array(
				'id'      => 'color',
				'type'    => 'color',
				'label'   => __( 'Colour', 'xt-woo-variation-swatches' ),
				'help'    => __( 'The colour this swatch shows on product pages and in grids.', 'xt-woo-variation-swatches' ),
				'default' => '',
				'objects' => $of( 'color' ),
			);
		}

		if ( $of( 'image' ) ) {
			$fields[] = array(
				'id'      => 'image',
				'type'    => 'media',
				'label'   => __( 'Image', 'xt-woo-variation-swatches' ),
				'help'    => __( 'The picture this swatch shows, such as a fabric or a pattern. Square images look best.', 'xt-woo-variation-swatches' ),
				'default' => 0,
				'objects' => $of( 'image' ),
			);
		}

		return $fields;
	}

	/**
	 * Swatch kind of a term ('' when its attribute has no swatch type).
	 *
	 * @param int $term_id Term id.
	 * @return string
	 */
	public static function term_kind( $term_id ) {
		$term  = get_term( (int) $term_id );
		$kinds = self::taxonomy_kinds();
		return $term && ! is_wp_error( $term ) && isset( $kinds[ $term->taxonomy ] ) ? $kinds[ $term->taxonomy ] : '';
	}

	/**
	 * A colour as the storefront prints it: a theme palette pick becomes its CSS variable.
	 *
	 * @param string $color Colour from the app.
	 * @return string
	 */
	protected static function css_color( $color ) {
		$color = (string) $color;
		if ( 0 === strpos( $color, 'preset:color|' ) ) {
			return 'var(--wp--preset--color--' . sanitize_key( substr( $color, 13 ) ) . ')';
		}
		return sanitize_text_field( $color );
	}

	/**
	 * A stored colour as the app's colour control reads it.
	 *
	 * @param string $color Stored colour.
	 * @return string
	 */
	protected static function app_color( $color ) {
		if ( preg_match( '/^var\(--wp--preset--color--([a-z0-9-]+)\)$/', (string) $color, $m ) ) {
			return 'preset:color|' . $m[1];
		}
		return (string) $color;
	}

	/**
	 * Panel values of a product or term.
	 *
	 * @param int    $object_id Post or term id.
	 * @param string $type      'post' or 'term'.
	 * @return array
	 */
	public static function load( $object_id, $type = 'post' ) {

		$kind   = 'term' === $type ? self::term_kind( $object_id ) : '';
		$values = array();

		if ( 'color' === $kind ) {
			$values['color'] = self::app_color( get_term_meta( $object_id, 'color', true ) );
		} elseif ( 'image' === $kind ) {
			$values['image'] = (int) get_term_meta( $object_id, 'image', true );
		}

		/**
		 * Panel values of a product or term (Pro adds its fields).
		 *
		 * @param array  $values    Values.
		 * @param int    $object_id Post or term id.
		 * @param string $type      'post' or 'term'.
		 * @param string $kind      Swatch kind of the term ('' for products and other terms).
		 */
		return (array) apply_filters( 'xt_woovs_panel_load', $values, $object_id, $type, $kind );
	}

	/**
	 * Save the panel's values where 1.9.x keeps them.
	 *
	 * @param int    $object_id Post or term id.
	 * @param array  $values    All values (changed merged over current).
	 * @param string $type      'post' or 'term'.
	 */
	public static function save( $object_id, $values, $type = 'post' ) {

		$values = is_array( $values ) ? $values : array();
		$kind   = 'term' === $type ? self::term_kind( $object_id ) : '';

		/**
		 * Save the panel's values (Pro saves its fields).
		 *
		 * @param int    $object_id Post or term id.
		 * @param array  $values    Values.
		 * @param string $type      'post' or 'term'.
		 * @param string $kind      Swatch kind of the term ('' for products and other terms).
		 */
		do_action( 'xt_woovs_panel_save', $object_id, $values, $type, $kind );

		if ( '' === $kind ) {
			return;
		}

		$meta = array();

		if ( 'color' === $kind && array_key_exists( 'color', $values ) ) {
			$meta['color'] = self::css_color( $values['color'] );
		}
		if ( 'image' === $kind && array_key_exists( 'image', $values ) ) {
			$meta['image'] = $values['image'] ? (string) absint( $values['image'] ) : '';
		}

		foreach ( $meta as $key => $value ) {
			update_term_meta( $object_id, $key, $value );
		}
	}

	/**
	 * Attribute term lists: a "Swatch" column with the colour or image.
	 */
	public static function term_list_hooks() {

		foreach ( array_keys( self::taxonomy_kinds() ) as $taxonomy ) {
			add_filter( 'manage_edit-' . $taxonomy . '_columns', array( __CLASS__, 'columns' ) );
			add_filter( 'manage_' . $taxonomy . '_custom_column', array( __CLASS__, 'column' ), 10, 3 );
		}

		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'list_styles' ) );
	}

	/**
	 * The swatch column, after the checkbox.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public static function columns( $columns ) {
		$first = isset( $columns['cb'] ) ? array( 'cb' => $columns['cb'] ) : array();
		unset( $columns['cb'] );
		return array_merge( $first, array( 'xt_woovs_swatch' => __( 'Swatch', 'xt-woo-variation-swatches' ) ), $columns );
	}

	/**
	 * A term's swatch: colour dot, image thumb or label chip.
	 *
	 * @param string $content Content.
	 * @param string $column  Column.
	 * @param int    $term_id Term id.
	 * @return string
	 */
	public static function column( $content, $column, $term_id ) {

		if ( 'xt_woovs_swatch' !== $column ) {
			return $content;
		}

		$kind = self::term_kind( $term_id );
		$term = get_term( $term_id );
		$out  = '';

		if ( 'color' === $kind ) {
			$color = (string) get_term_meta( $term_id, 'color', true );
			$out   = '' !== $color
				? '<span class="xt-woovs-chip is-color" style="--c:' . esc_attr( $color ) . '" title="' . esc_attr( $color ) . '"></span>'
				: '<span class="xt-woovs-chip is-empty" title="' . esc_attr__( 'No colour yet', 'xt-woo-variation-swatches' ) . '"></span>';
		} elseif ( 'image' === $kind ) {
			$image = (int) get_term_meta( $term_id, 'image', true );
			$src   = $image ? wp_get_attachment_image_url( $image, 'thumbnail' ) : '';
			$out   = $src
				? '<span class="xt-woovs-chip is-image"><img src="' . esc_url( $src ) . '" alt="" loading="lazy" /></span>'
				: '<span class="xt-woovs-chip is-empty" title="' . esc_attr__( 'No image yet', 'xt-woo-variation-swatches' ) . '"></span>';
		} elseif ( 'label' === $kind && $term && ! is_wp_error( $term ) ) {
			$out = '<span class="xt-woovs-chip is-label">' . esc_html( $term->name ) . '</span>';
		}

		/**
		 * The swatch column's content of a term.
		 *
		 * @param string $out     Content.
		 * @param int    $term_id Term id.
		 * @param string $kind    Swatch kind.
		 */
		$out = (string) apply_filters( 'xt_woovs_term_column', $out, $term_id, $kind );

		return '<span class="xt-woovs-cell">' . $out . '</span>';
	}

	/**
	 * Styles of the swatch column (attribute term lists only).
	 *
	 * @param string $hook Admin page.
	 */
	public static function list_styles( $hook ) {

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( 'edit-tags.php' !== $hook || ! $screen || ! isset( self::taxonomy_kinds()[ (string) $screen->taxonomy ] ) ) {
			return;
		}

		$core = xt_woo_variation_swatches();
		wp_enqueue_style( 'xt-woovs-panel', $core->plugin_url( 'admin/assets/css', 'swatches-panel.css' ), array(), $core->plugin_version() );
	}
}
