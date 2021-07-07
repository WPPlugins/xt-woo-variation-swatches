<?php

$fields[] = array(
    'id' => 'ajax_variation_threshold',
    'section' => 'swatch-global',
    'label' => esc_html__('Ajax Variation Threshold', 'xt-woo-variation-swatches'),
    'description' => esc_html__('When your variable product has more than X variations, WooCommerce starts to use ajax to load your selected variation. This changes the way the dropdown fields / swatches work – where before you could select some options and others would become unavailable/disabled, now you have to select all options before finding out the variation you selected is not available. You can increase the threshold to avoid that, however keep in mind that if a product has a lot of variations, loading them on demand via ajax is faster than loading them all at once.', 'xt-woo-variation-swatches'),
    'type' => 'slider',
    'choices' => array(
        'min' => '10',
        'max' => '1000',
        'step' => '1',
    ),
    'default' => 50
);
