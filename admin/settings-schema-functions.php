<?php
/**
 * Helpers the settings schema calls (XT Framework 3). Loaded before the schema.
 *
 * @package XT_Woo_Variation_Swatches
 */

defined( 'ABSPATH' ) || exit;

// Swatch editors on the framework's product and term panel (the schema's `product_panel`).
require_once dirname( __DIR__ ) . '/includes/class-xt-woovs-v3-panels.php';
XT_Woo_Variation_Swatches_V3_Panels::init();

if ( ! function_exists( 'xt_woovs_schema_attributes' ) ) {

	/**
	 * Global product attributes (lazy: only when the app, a save or an import needs the list), as the
	 * 2.x fields list them (`pa_<name>` => label), optionally of some swatch types only.
	 *
	 * @param array|null $types Attribute types (color, image, label), null for all.
	 * @return array
	 */
	function xt_woovs_schema_attributes( $types = null ) {

		$options = array();

		foreach ( function_exists( 'wc_get_attribute_taxonomies' ) ? wc_get_attribute_taxonomies() : array() as $attribute ) {

			if ( ! empty( $types ) && ! in_array( $attribute->attribute_type, (array) $types, true ) ) {
				continue;
			}

			$options[ 'pa_' . $attribute->attribute_name ] = $attribute->attribute_label;
		}

		return $options;
	}
}

if ( ! function_exists( 'xt_woovs_schema_image_attributes' ) ) {

	/**
	 * Global attributes of the Image swatch type (lazy).
	 *
	 * @return array
	 */
	function xt_woovs_schema_image_attributes() {
		return xt_woovs_schema_attributes( array( 'image' ) );
	}
}

if ( ! function_exists( 'xt_woovs_schema_html' ) ) {

	/**
	 * Read-only notes of the settings app (the 2.x Customizer's "custom" controls are headings only).
	 *
	 * @param string $id Field id.
	 * @return string HTML.
	 */
	function xt_woovs_schema_html( $id ) {
		return '';
	}
}
