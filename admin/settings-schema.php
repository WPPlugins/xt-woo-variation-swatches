<?php
/**
 * XT Variation Swatches settings schema (XT Framework 3).
 *
 * Storage-compatible: every setting stays where 1.9.x keeps it, in the `xt_woovs` Customizer array,
 * under the same key and in the same shape (framework-3.md 10.2). Field ids are the 1.9.x Customizer
 * ids, so nothing is migrated, the Customizer keeps working on the
 * same values and a downgrade shows the same settings. Ids are public: only add, never rename or remove.
 *
 * Pro: `tier => 'pro'` marks every setting the 1.9.x Customizer registered only for licensed sites.
 * While a licence is inactive they read as defaults and their saved values are kept (they apply again
 * on renewal).
 *
 * @package XT_Woo_Variation_Swatches
 */

defined( 'ABSPATH' ) || exit;

$xt_woovs_sections = array(
	array(
		'id'          => 'swatch-global',
		'group'       => 'general',
		'icon'        => 'menu',
		'visual'      => false,
		'why'         => __( 'These settings change how variations load and which ones show, not how swatches look.', 'xt-woo-variation-swatches' ),
		'title'       => __( 'Global settings', 'xt-woo-variation-swatches' ),
		'description' => __( 'How variations load on product pages.', 'xt-woo-variation-swatches' ),
	),
);

// Product page sections. Pro adds tooltips and the shop and category grid sections (includes/pro).
foreach (
	array(
		'single' => array(
			'group' => 'single',
			'where' => __( 'on product pages', 'xt-woo-variation-swatches' ),
		),
	) as $xt_woovs_type => $xt_woovs_where
) {
	$xt_woovs_type_sections = array(
		/* translators: %s: where the swatches show, e.g. "on product pages". */
		'general' => array( 'list', __( 'General', 'xt-woo-variation-swatches' ), __( 'Turn swatches on and choose how attributes become swatches %s.', 'xt-woo-variation-swatches' ) ),
		/* translators: %s: where the swatches show, e.g. "on product pages". */
		'styling' => array( 'grid', __( 'Look and feel', 'xt-woo-variation-swatches' ), __( 'Alignment, spacing and disabled swatches %s.', 'xt-woo-variation-swatches' ) ),
		/* translators: %s: where the swatches show, e.g. "on product pages". */
		'label'   => array( 'name', __( 'Label swatches', 'xt-woo-variation-swatches' ), __( 'Size, colours and borders of text swatches %s.', 'xt-woo-variation-swatches' ) ),
		/* translators: %s: where the swatches show, e.g. "on product pages". */
		'color'   => array( 'badge', __( 'Colour swatches', 'xt-woo-variation-swatches' ), __( 'Size, shape and borders of colour swatches %s.', 'xt-woo-variation-swatches' ) ),
		/* translators: %s: where the swatches show, e.g. "on product pages". */
		'image'   => array( 'page', __( 'Image swatches', 'xt-woo-variation-swatches' ), __( 'Size, shape and borders of image swatches %s.', 'xt-woo-variation-swatches' ) ),
	);
	foreach ( $xt_woovs_type_sections as $xt_woovs_key => $xt_woovs_section ) {
		$xt_woovs_sections[] = array(
			'id'          => $xt_woovs_type . '-swatch-' . $xt_woovs_key,
			'group'       => $xt_woovs_where['group'],
			'icon'        => $xt_woovs_section[0],
			'part'        => $xt_woovs_type,
			'visual'      => true,
			'title'       => $xt_woovs_section[1],
			/* translators: %s: on product pages / in shop and category grids */
			'description' => sprintf( $xt_woovs_section[2], $xt_woovs_where['where'] ),
		);
	}
}

$xt_schema = array(
	// Pro features by name (the free build has none of them; Compare Free and Pro).
	'pro_features'  => array(
		__( 'Swatches in shop and category grids, including block product grids', 'xt-woo-variation-swatches' ),
		__( 'Grid display: inline, on hover, in a modal or in a drawer', 'xt-woo-variation-swatches' ),
		__( 'Catalog mode and image switch on hover in grids', 'xt-woo-variation-swatches' ),
		__( 'Swatches set per product', 'xt-woo-variation-swatches' ),
		__( 'Swatch tooltips with text or images', 'xt-woo-variation-swatches' ),
		__( 'Captions under colour and image swatches', 'xt-woo-variation-swatches' ),
		__( 'Full swatch styling: colours, borders, sizes, spacing and featured attributes', 'xt-woo-variation-swatches' ),
		__( 'Disabled swatch behaviour and hidden out of stock variations', 'xt-woo-variation-swatches' ),
		__( 'Attribute image as the variation image', 'xt-woo-variation-swatches' ),
		__( 'Swatches in quick views', 'xt-woo-variation-swatches' ),
		__( 'Insights: variations added to cart from grids and the revenue they bring', 'xt-woo-variation-swatches' ),
	),

	'version'   => 1,
	'storage'   => array(
		'type'   => 'array',
		'option' => 'xt_woovs',
	),

	'groups'    => array(
		array(
			'id'    => 'single',
			'title' => __( 'Product pages', 'xt-woo-variation-swatches' ),
		),
		array(
			'id'    => 'general',
			'title' => __( 'Behaviour', 'xt-woo-variation-swatches' ),
		),
	),

	// Section ids are the 1.9.x Customizer section ids.
	'sections'  => $xt_woovs_sections,

	// Ids are the 1.9.x Customizer ids (tests/test-schema-parity.php). Add, never rename or remove.
	'fields'    => array(
		array(
			'id'      => 'disable_ajax_variation_threshold',
			'section' => 'swatch-global',
			'label'   => __( 'Disable Ajax Variation Threshold', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => false,
			'help'    => __( 'When your variable product has more than X variations, WooCommerce starts to use ajax to load your selected variation. This changes the way the dropdown fields / swatches work – where before you could select some options and others would become unavailable/disabled, now you have to select all options before finding out the variation you selected is not available. You can either disable ajax threshold or increase it to avoid that, however keep in mind that if a product has a lot of variations, loading them on demand via ajax is faster than loading them all at once.', 'xt-woo-variation-swatches' ),
			'preview' => array( 'mode' => 'reload' ),
		),
		array(
			'id'      => 'ajax_variation_threshold',
			'section' => 'swatch-global',
			'label'   => __( 'Ajax Variation Threshold', 'xt-woo-variation-swatches' ),
			'type'    => 'range',
			'default' => 50,
			'min'     => 10,
			'max'     => 1000,
			'step'    => 1,
			'show_if' => array(
				array( 'disable_ajax_variation_threshold', 'falsy' ),
			),
			'preview' => array( 'mode' => 'reload' ),
		),
		array(
			'id'      => 'single_swatches_enabled',
			'section' => 'single-swatch-general',
			'label'   => __( 'Enable Swatches.', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => true,
			'preview' => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_other_to_label',
			'section' => 'single-swatch-general',
			'label'   => __( 'Automatically convert Dropdowns to Label Swatch by default.', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => true,
			'preview' => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_color_to_image',
			'section' => 'single-swatch-general',
			'label'   => __( 'Automatically convert Dropdowns to Image Swatch if variation has an image.', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => true,
			'preview' => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'        => 'single_color_to_image_custom_attributes',
			'section'   => 'single-swatch-general',
			'label'     => __( 'Select Custom Attributes', 'xt-woo-variation-swatches' ),
			'type'      => 'collection',
			'codec'     => 'xirki-repeater',
			'fields'    => array(
				array(
					'id'           => 'attribute',
					'label'        => __( 'Custom Attribute', 'xt-woo-variation-swatches' ),
					'type'         => 'text',
					'translatable' => false,
					'default'      => '',
					'column'       => true,
				),
			),
			'add_label' => __( 'Add custom attribute', 'xt-woo-variation-swatches' ),
			'default'   => array(
				array( 'attribute' => 'color' ),
				array( 'attribute' => 'image' ),
			),
			'help'      => __( 'Enter attribute names that will be converted to image swatches. If more than one attribute is available, only the first one will be converted. Note: this will only work if each variation has an image assigned.', 'xt-woo-variation-swatches' ),
			'show_if'   => array(
				array( 'single_color_to_image', 'truthy' ),
			),
			'preview'   => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_attribute_image_preview',
			'section' => 'single-swatch-general',
			'label'   => __( 'Use images from attribute options as a variation image preview.', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => false,
			'help'    => __( 'This could be useful if you have lot\'s of variations without images assigned to them. Instead of having to add an image for each variation, you can use the images that are already set within one of your Global or Custom attributes of type image.', 'xt-woo-variation-swatches' ),
			'preview' => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'        => 'single_attribute_image_preview_attributes',
			'section'   => 'single-swatch-general',
			'label'     => __( 'Select Global Attributes', 'xt-woo-variation-swatches' ),
			'type'      => 'collection',
			'codec'     => 'xirki-repeater',
			'fields'    => array(
				array(
					'id'           => 'attribute',
					'label'        => __( 'Global Attribute', 'xt-woo-variation-swatches' ),
					'type'         => 'select',
					'options'      => 'xt_woovs_schema_image_attributes',
					'translatable' => false,
					'default'      => 'color',
					'column'       => true,
				),
			),
			'add_label' => __( 'Add global attribute', 'xt-woo-variation-swatches' ),
			'default'   => array(),
			'help'      => __( 'Select global attributes (image type) where their option images will be used as main image preview. If more than one attribute is available for a product, only the first one will be used.', 'xt-woo-variation-swatches' ),
			'show_if'   => array(
				array( 'single_attribute_image_preview', 'truthy' ),
			),
			'preview'   => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_enable_deselect',
			'section' => 'single-swatch-general',
			'label'   => __( 'Deselect on Click', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => true,
			'help'    => __( 'If a swatch is selected, clicking on it again will deselect it.', 'xt-woo-variation-swatches' ),
			'preview' => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_auto_select_first_on_select',
			'section' => 'single-swatch-general',
			'label'   => __( 'Auto Select First Option after selecting at least 1 option', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => true,
			'help'    => __( 'This will auto select first option of each attribute only after selecting at least 1 option. This will force the image to switch without having to select all options.', 'xt-woo-variation-swatches' ),
			'preview' => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_auto_select_first',
			'section' => 'single-swatch-general',
			'label'   => __( 'Auto Select First Option on page load', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => false,
			'help'    => __( 'This will auto select first option of each attribute by default', 'xt-woo-variation-swatches' ),
			'preview' => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_variation_reset',
			'section' => 'single-swatch-general',
			'label'   => __( 'Hide Variation Reset Link', 'xt-woo-variation-swatches' ),
			'type'    => 'choice-cards',
			'options' => array( 'visible' => __( 'No', 'xt-woo-variation-swatches' ), 'hide' => __( 'Yes', 'xt-woo-variation-swatches' ) ),
			'default' => 'visible',
			'preview' => array( 'mode' => 'class', 'part' => 'single-wrap', 'class' => 'xt_woovs-reset-{value}', 'state' => 'product-active' ),
		),
		array(
			'id'      => 'single_swatches_align',
			'section' => 'single-swatch-styling',
			'label'   => __( 'Swatches Alignment', 'xt-woo-variation-swatches' ),
			'type'    => 'choice-cards',
			'options' => array( 'left' => __( 'Left', 'xt-woo-variation-swatches' ), 'center' => __( 'Center', 'xt-woo-variation-swatches' ), 'right' => __( 'Right', 'xt-woo-variation-swatches' ) ),
			'default' => 'left',
			'preview' => array( 'mode' => 'class', 'part' => 'single-wrap', 'class' => 'xt_woovs-align-{value}', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_label_swatch_style',
			'section' => 'single-swatch-label',
			'label'   => __( 'Label Swatch Style', 'xt-woo-variation-swatches' ),
			'type'    => 'choice-cards',
			'options' => array( 'xt_woovs-square' => __( 'Square', 'xt-woo-variation-swatches' ), 'xt_woovs-round' => __( 'Circle', 'xt-woo-variation-swatches' ), 'xt_woovs-round_corner' => __( 'Rounded', 'xt-woo-variation-swatches' ) ),
			'default' => 'xt_woovs-square',
			'preview' => array( 'mode' => 'class', 'part' => 'single-label-swatches', 'class' => '{value}', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_label_swatch_flex_mode',
			'section' => 'single-swatch-label',
			'label'   => __( 'Label Swatch Flex Mode', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => false,
			'preview' => array( 'mode' => 'reload', 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_label_swatch_stretch',
			'section' => 'single-swatch-label',
			'label'   => __( 'Stretch Label Swatch', 'xt-woo-variation-swatches' ),
			'type'    => 'toggle',
			'codec'   => 'one-zero',
			'default' => false,
			'show_if' => array(
				array( 'single_label_swatch_flex_mode', 'truthy' ),
			),
			'css'     => array( 'var' => '--xt-woovs-single-label-flex' ),
			'preview' => array( 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_label_swatch_max_per_row',
			'section' => 'single-swatch-label',
			'label'   => __( 'Max Swatches Per Row', 'xt-woo-variation-swatches' ),
			'type'    => 'range',
			'default' => 4,
			'min'     => 1,
			'max'     => 10,
			'step'    => 1,
			'help'    => __( 'How many swatches would you like to display per row.', 'xt-woo-variation-swatches' ),
			'show_if' => array(
				array( 'single_label_swatch_flex_mode', 'truthy' ),
			),
			'css'     => array( 'var' => '--xt-woovs-single-labels-per-row' ),
			'preview' => array( 'part' => 'single', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_label_swatch_min_width',
			'section' => 'single-swatch-label',
			'label'   => __( 'Label Swatch Min Width', 'xt-woo-variation-swatches' ),
			'type'    => 'range',
			'default' => 50,
			'min'     => 10,
			'max'     => 100,
			'step'    => 1,
			'show_if' => array(
				array( 'single_label_swatch_flex_mode', 'falsy' ),
			),
			'preview' => array( 'mode' => 'refresh', 'part' => 'styles', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_label_swatch_height',
			'section' => 'single-swatch-label',
			'label'   => __( 'Label Swatch Height', 'xt-woo-variation-swatches' ),
			'type'    => 'range',
			'default' => 30,
			'min'     => 10,
			'max'     => 100,
			'step'    => 1,
			'preview' => array( 'mode' => 'refresh', 'part' => 'styles', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_label_swatch_size',
			'section' => 'single-swatch-label',
			'label'   => __( 'Label Swatch Font Size', 'xt-woo-variation-swatches' ),
			'type'    => 'range',
			'default' => 13,
			'min'     => 10,
			'max'     => 60,
			'step'    => 1,
			'preview' => array( 'mode' => 'refresh', 'part' => 'styles', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_color_swatch_style',
			'section' => 'single-swatch-color',
			'label'   => __( 'Color Swatch Style', 'xt-woo-variation-swatches' ),
			'type'    => 'choice-cards',
			'options' => array( 'xt_woovs-square' => __( 'Square', 'xt-woo-variation-swatches' ), 'xt_woovs-round' => __( 'Circle', 'xt-woo-variation-swatches' ), 'xt_woovs-round_corner' => __( 'Rounded', 'xt-woo-variation-swatches' ) ),
			'default' => 'xt_woovs-round',
			'preview' => array( 'mode' => 'class', 'part' => 'single-color-swatches', 'class' => '{value}', 'state' => 'colours' ),
		),
		array(
			'id'      => 'single_color_swatch_width',
			'section' => 'single-swatch-color',
			'label'   => __( 'Color Swatch Width', 'xt-woo-variation-swatches' ),
			'type'    => 'range',
			'default' => 50,
			'min'     => 10,
			'max'     => 80,
			'step'    => 1,
			'preview' => array( 'mode' => 'refresh', 'part' => 'styles', 'state' => 'colours' ),
		),
		array(
			'id'      => 'single_color_swatch_height',
			'section' => 'single-swatch-color',
			'label'   => __( 'Color Swatch Height', 'xt-woo-variation-swatches' ),
			'type'    => 'range',
			'default' => 50,
			'min'     => 10,
			'max'     => 80,
			'step'    => 1,
			'preview' => array( 'mode' => 'refresh', 'part' => 'styles', 'state' => 'colours' ),
		),
		array(
			'id'      => 'single_image_swatch_style',
			'section' => 'single-swatch-image',
			'label'   => __( 'Image Swatch Style', 'xt-woo-variation-swatches' ),
			'type'    => 'choice-cards',
			'options' => array( 'xt_woovs-square' => __( 'Square', 'xt-woo-variation-swatches' ), 'xt_woovs-round' => __( 'Circle', 'xt-woo-variation-swatches' ), 'xt_woovs-round_corner' => __( 'Rounded', 'xt-woo-variation-swatches' ) ),
			'default' => 'xt_woovs-round_corner',
			'preview' => array( 'mode' => 'class', 'part' => 'single-image-swatches', 'class' => '{value}', 'state' => 'product' ),
		),
		array(
			'id'      => 'single_image_swatch_size',
			'section' => 'single-swatch-image',
			'label'   => __( 'Image Swatch Size', 'xt-woo-variation-swatches' ),
			'type'    => 'range',
			'default' => 50,
			'min'     => 10,
			'max'     => 120,
			'step'    => 1,
			'preview' => array( 'mode' => 'refresh', 'part' => 'styles', 'state' => 'product' ),
		),
	),

	// Swatches are always on (each place has its own switch). Pro adds Insights.
	'modules'   => array(
		array(
			'id'          => 'core',
			'title'       => __( 'Variation Swatches', 'xt-woo-variation-swatches' ),
			'description' => __( 'Colour, image and label swatches instead of variation dropdowns.', 'xt-woo-variation-swatches' ),
			'default'     => true,
			'locked'      => true,
			'group'       => 'core',
			'section'     => 'single-swatch-general',
		),
	),

	'preview'   => array(
		'url'    => 'shop',
		'parts'  => array(
			array(
				// The 2.x Customizer CSS (selector rules): swapped in place from the server, no reload.
				'id'       => 'styles',
				'title'    => __( 'Styles', 'xt-woo-variation-swatches' ),
				'selector' => '#xirki-inline-styles-inline-css',
			),
			array(
				'id'       => 'single',
				'title'    => __( 'Swatches on the product page', 'xt-woo-variation-swatches' ),
				'selector' => 'form.xt_woovs-single-product',
				'section'  => 'single-swatch-general',
			),
			array(
				// Wrapper classes (alignment, reset link, disabled behaviour): instant class previews.
				'id'       => 'single-wrap',
				'title'    => __( 'Swatch options on the product page', 'xt-woo-variation-swatches' ),
				'selector' => 'form.xt_woovs-single-product .xt_woovs-swatches-wrap',
				'section'  => 'single-swatch-general',
			),
			array(
				// One kind of swatch in one context, so a style class swap never reaches the other kinds.
				'id'       => 'single-label-swatches',
				'title'    => __( 'Label swatches on the product page', 'xt-woo-variation-swatches' ),
				'selector' => 'form.xt_woovs-single-product li.swatch:has(> .swatch-label-inner)',
				'section'  => 'single-swatch-label',
			),
			array(
				// One kind of swatch in one context, so a style class swap never reaches the other kinds.
				'id'       => 'single-color-swatches',
				'title'    => __( 'Colour swatches on the product page', 'xt-woo-variation-swatches' ),
				'selector' => 'form.xt_woovs-single-product li.swatch:has(> .swatch-color-inner)',
				'section'  => 'single-swatch-color',
			),
			array(
				// One kind of swatch in one context, so a style class swap never reaches the other kinds.
				'id'       => 'single-image-swatches',
				'title'    => __( 'Image swatches on the product page', 'xt-woo-variation-swatches' ),
				'selector' => 'form.xt_woovs-single-product li.swatch:has(> .swatch-image-inner)',
				'section'  => 'single-swatch-image',
			),
		),
		'states' => array(
			array(
				'id'    => 'default',
				'title' => __( 'Shop', 'xt-woo-variation-swatches' ),
				'url'   => 'shop',
			),
			array(
				'id'    => 'product',
				'title' => __( 'A variable product', 'xt-woo-variation-swatches' ),
				// A variable product of the store (resolved by the plugin, xtfw_preview_url).
				'url'   => 'xt-woovs-variable-product',
			),
			array(
				// Hover, selected and tooltip looks only show on a swatch in use: one is chosen and one hovered.
				'id'     => 'product-active',
				'title'  => __( 'A variable product, swatches in use', 'xt-woo-variation-swatches' ),
				'url'    => 'xt-woovs-variable-product',
				'action' => 'xtWoovsPreview.singleActive',
			),
			array(
				// The store turns colours into variation images; this product keeps its colour swatches in the preview.
				'id'    => 'colours',
				'title' => __( 'A product with colour swatches', 'xt-woo-variation-swatches' ),
				'url'   => 'xt-woovs-colour-product',
			),
			array(
				'id'     => 'colours-active',
				'title'  => __( 'A product with colour swatches, in use', 'xt-woo-variation-swatches' ),
				'url'    => 'xt-woovs-colour-product',
				'action' => 'xtWoovsPreview.singleActive',
			),
			array(
				// Colours turned into variation images keep the colour tooltip; image settings need real image swatches.
				'id'     => 'images-active',
				'title'  => __( 'A product with image swatches, in use', 'xt-woo-variation-swatches' ),
				'url'    => 'xt-woovs-image-product',
				'action' => 'xtWoovsPreview.singleActive',
			),
		),
	),

	// Attribute term swatches (term add/edit forms): includes/class-xt-woovs-v3-panels.php. Pro adds tooltips and the product tab.
	'product_panel' => XT_Woo_Variation_Swatches_V3_Panels::panel(),

	// New installs only (sites updating from 1.9.x never see it).
	'wizard'    => array(
		'steps' => array(
			array(
				'id'     => 'where',
				'title'  => __( 'Where should swatches show?', 'xt-woo-variation-swatches' ),
				'fields' => array( 'single_swatches_enabled' ),
			),
		),
	),
);

// Pro builds add their settings from includes/pro/, which the free build does not contain.
if ( is_readable( dirname( __DIR__ ) . '/includes/pro/settings-schema.php' ) && is_callable( array( '\XTFW\Settings\Schema', 'merge_pro' ) ) ) {
	$xt_schema = \XTFW\Settings\Schema::merge_pro( $xt_schema, include dirname( __DIR__ ) . '/includes/pro/settings-schema.php' );
}

// Groups, essentials and option descriptions of the settings app (frameworks without
// Schema::with_navigation() skip it and show each section as one list).
if ( is_callable( array( '\XTFW\Settings\Schema', 'with_navigation' ) ) ) {
	$xt_woovs_nav = require __DIR__ . '/settings-schema-nav.php';
	if ( is_readable( dirname( __DIR__ ) . '/includes/pro/settings-schema-nav.php' ) ) {
		$xt_woovs_nav_pro = require dirname( __DIR__ ) . '/includes/pro/settings-schema-nav.php';
		$xt_woovs_nav     = array(
			'sections' => array_merge( $xt_woovs_nav['sections'], $xt_woovs_nav_pro['sections'] ),
			'options'  => array_merge( $xt_woovs_nav['options'], $xt_woovs_nav_pro['options'] ),
		);
	}
	$xt_schema = \XTFW\Settings\Schema::with_navigation( $xt_schema, $xt_woovs_nav );
}

return $xt_schema;
