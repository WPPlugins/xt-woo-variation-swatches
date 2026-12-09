<?php
/**
 * Settings navigation of XT Variation Swatches (XT Framework 3, docs/framework-3-api.md §10.25): the
 * groups of each section and the essential settings shown when a group opens (the rest sit under More
 * options). Pro sections are in includes/pro/settings-schema-nav.php. Applied with
 * Schema::with_navigation() after the Pro settings are merged; ids of settings a build does not have
 * are ignored.
 *
 * @package XT_Woo_Variation_Swatches
 */

defined( 'ABSPATH' ) || exit;

return array(
	'sections' => array(
		'single-swatch-general' => array(
			array(
				'id'        => 'swatches',
				'label'     => __( 'Swatches', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_swatches_enabled', 'single_other_to_label', 'single_color_to_image', 'single_color_to_image_custom_attributes' ),
				'essential' => array( 'single_swatches_enabled', 'single_other_to_label', 'single_color_to_image' ),
			),
			array(
				'id'        => 'variation-image',
				'label'     => __( 'Variation image', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_attribute_image_preview', 'single_attribute_image_preview_attributes' ),
				'essential' => array( 'single_attribute_image_preview', 'single_attribute_image_preview_attributes' ),
			),
			array(
				'id'        => 'selection',
				'label'     => __( 'Selection', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_enable_deselect', 'single_auto_select_first_on_select', 'single_auto_select_first', 'single_variation_reset' ),
				'essential' => array( 'single_enable_deselect', 'single_auto_select_first', 'single_variation_reset' ),
			),
		),
		'single-swatch-styling' => array(
			array(
				'id'        => 'alignment-and-labels',
				'label'     => __( 'Alignment and labels', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_swatches_align', 'single_attr_label_position', 'single_attr_selected_value', 'single_attr_label_margin_bottom' ),
				'essential' => array( 'single_swatches_align', 'single_attr_label_position', 'single_attr_selected_value' ),
			),
			array(
				'id'        => 'disabled-swatches',
				'label'     => __( 'Disabled swatches', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_swatch_behavior', 'single_swatch_disabled_clickable' ),
				'essential' => array( 'single_swatch_behavior', 'single_swatch_disabled_clickable' ),
			),
			array(
				'id'        => 'featured-attribute',
				'label'     => __( 'Featured attribute', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_swatch_featured_global_attribute', 'single_swatch_featured_custom_attribute', 'single_swatch_featured_attribute_size' ),
				'essential' => array( 'single_swatch_featured_global_attribute', 'single_swatch_featured_attribute_size' ),
			),
			array(
				'id'        => 'spacing',
				'label'     => __( 'Spacing', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_swatches_container_spacing', 'single_horizontal_gap', 'single_vertical_gap', 'single_attr_vertical_gap' ),
				'essential' => array( 'single_horizontal_gap', 'single_vertical_gap', 'single_attr_vertical_gap' ),
			),
		),
		'single-swatch-label'   => array(
			array(
				'id'        => 'shape-and-size',
				'label'     => __( 'Shape and size', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_label_swatch_style', 'single_label_swatch_flex_mode', 'single_label_swatch_stretch', 'single_label_swatch_max_per_row', 'single_label_swatch_min_width', 'single_label_swatch_height', 'single_label_swatch_size' ),
				'essential' => array( 'single_label_swatch_style', 'single_label_swatch_height', 'single_label_swatch_size' ),
			),
			array(
				'id'        => 'colours',
				'label'     => __( 'Colours', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_label_swatch_color', 'single_label_swatch_color_hover', 'single_label_swatch_color_selected', 'single_label_swatch_background', 'single_label_swatch_background_hover', 'single_label_swatch_background_selected' ),
				'essential' => array( 'single_label_swatch_color', 'single_label_swatch_background', 'single_label_swatch_color_selected', 'single_label_swatch_background_selected' ),
			),
			array(
				'id'        => 'borders',
				'label'     => __( 'Borders', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_label_swatch_border', 'single_label_swatch_border_hover', 'single_label_swatch_border_selected' ),
				'essential' => array( 'single_label_swatch_border', 'single_label_swatch_border_selected' ),
			),
			array(
				'id'        => 'tooltip',
				'label'     => __( 'Tooltip', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_label_swatch_tooltip' ),
				'essential' => array( 'single_label_swatch_tooltip' ),
			),
		),
		'single-swatch-color'   => array(
			array(
				'id'        => 'shape-and-size',
				'label'     => __( 'Shape and size', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_color_swatch_style', 'single_color_show_caption', 'single_color_swatch_width', 'single_color_swatch_height', 'single_color_swatch_padding' ),
				'essential' => array( 'single_color_swatch_style', 'single_color_swatch_width', 'single_color_swatch_height', 'single_color_show_caption' ),
			),
			array(
				'id'        => 'borders',
				'label'     => __( 'Borders', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_color_swatch_border', 'single_color_swatch_border_hover', 'single_color_swatch_border_selected' ),
				'essential' => array( 'single_color_swatch_border', 'single_color_swatch_border_selected' ),
			),
			array(
				'id'        => 'tooltip',
				'label'     => __( 'Tooltip', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_color_swatch_tooltip' ),
				'essential' => array( 'single_color_swatch_tooltip' ),
			),
		),
		'single-swatch-image'   => array(
			array(
				'id'        => 'shape-and-size',
				'label'     => __( 'Shape and size', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_image_swatch_style', 'single_image_show_caption', 'single_image_swatch_size', 'single_image_swatch_padding' ),
				'essential' => array( 'single_image_swatch_style', 'single_image_swatch_size', 'single_image_show_caption' ),
			),
			array(
				'id'        => 'borders',
				'label'     => __( 'Borders', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_image_swatch_border', 'single_image_swatch_border_hover', 'single_image_swatch_border_selected' ),
				'essential' => array( 'single_image_swatch_border', 'single_image_swatch_border_selected' ),
			),
			array(
				'id'        => 'tooltip',
				'label'     => __( 'Tooltip', 'xt-woo-variation-swatches' ),
				'fields'    => array( 'single_image_swatch_tooltip' ),
				'essential' => array( 'single_image_swatch_tooltip' ),
			),
		),
	),
	'options'  => array(),
);
