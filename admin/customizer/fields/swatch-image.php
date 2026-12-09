<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/** @global $type */
/** @global $element_prefix */
/** @global $page_prefix */

if ($type === 'single') {

    $fields[] = array(
        'id' => $type . '_image_swatch_style',
        'section' => $type . '-swatch-image',
        'label' => esc_html__('Image Swatch Style', 'xt-woo-variation-swatches'),
        'type' => 'radio-buttonset',
        'input_attrs' => array(
            'data-col' => '3'
        ),
        'default' => 'xt_woovs-round_corner',
        'choices' => array(
            'xt_woovs-square' => esc_html__('Square', 'xt-woo-variation-swatches'),
            'xt_woovs-round' => esc_html__('Circle', 'xt-woo-variation-swatches'),
            'xt_woovs-round_corner' => esc_html__('Rounded', 'xt-woo-variation-swatches'),
        ),
        'transport' => 'postMessage',
        'js_vars' => array(
            array(
                'element' => $element_prefix . ' .xt_woovs-swatches .swatch.swatch-image',
                'function' => 'class'
            )
        )
    );

    $fields[] = array(
        'id' => $type . '_image_swatch_size',
        'section' => $type . '-swatch-image',
        'label' => esc_html__('Image Swatch Size', 'xt-woo-variation-swatches'),
        'default' => self::types_default_values($type, 50, 35),
        'type' => 'slider',
        'choices' => array(
            'min' => '10',
            'max' => '120',
            'step' => '1',
        ),
        'transport' => 'auto',
        'output' => array(
            array(
                'element' => $element_prefix . ' .xt_woovs-swatches .swatch.swatch-image',
                'property' => 'width',
                'value_pattern' => '$px'
            ),
        )
    );

}
