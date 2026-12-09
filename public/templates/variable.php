<?php
/**
 * This file is used to markup the variable add to cart on product pages.
 *
 * This template can be overridden by copying it to yourtheme/xt-woo-variation-swatches/variable.php.
 *
 * Available global vars:
 *
 * @var $attributes
 * @var $available_variations
 *
 * HOWEVER, on occasion we will need to update template files and you (the theme developer).
 * will need to copy the new files to your theme to maintain compatibility. We try to do this.
 * as little as possible, but it does happen. When this occurs the version of the template file will.
 * be bumped and the readme will list any important changes.
 *
 * @see         https://docs.xplodedthemes.com/article/127-template-structure
 * @author 		XplodedThemes
 * @package     XT_Woo_Variation_Swatches/Templates
 * @version     1.6.2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

global $product;

$form_classes = xt_woo_variation_swatches()->frontend()->get_form_classes();
$wrap_classes = xt_woo_variation_swatches()->frontend()->get_wrap_classes();

$attribute_keys = array_keys($attributes);
$variations_json = wp_json_encode( $available_variations );

do_action('woocommerce_before_add_to_cart_form');

$form_action = $product->get_permalink();
?>

<form class="variations_form cart <?php echo esc_attr($form_classes); ?>"
    action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $form_action)); ?>"
    method="post" enctype='multipart/form-data'
    data-product_id="<?php echo absint($product->get_id()); ?>"
    data-product_variations="<?php echo function_exists( 'wc_esc_json' ) ? wc_esc_json( $variations_json ) : esc_attr( $variations_json ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped for an attribute by wc_esc_json(). ?>"
>

    <?php do_action('woocommerce_before_variations_form'); ?>

    <?php
    if (empty($available_variations) && false !== $available_variations) : ?>
        <p class="stock out-of-stock"><?php esc_html_e('This product is currently out of stock and unavailable.', 'xt-woo-variation-swatches'); ?></p>
    <?php else : ?>

        <div class="<?php echo esc_attr($wrap_classes); ?>">
                <table class="variations" cellspacing="0">
                    <tbody>
                    <?php foreach ($attributes as $attribute_name => $options) : ?>
                        <?php
                        $key = strtolower($attribute_name);
                        $default_option = !empty($selected_attributes[$key]) ? $selected_attributes[$key] : '';
                        ?>
                        <tr data-attribute="<?php echo esc_attr( sanitize_title( $attribute_name ) ); ?>">
                            <td class="label">
                                <label for="<?php echo esc_attr(sanitize_title($attribute_name)); ?>">
                                    <?php echo esc_html( wc_attribute_label( $attribute_name ) ); ?><span>:</span>
                                </label>
                                <?php if(!empty($default_option)): ?>
                                    <span class="xt_woovs-attribute-value"><?php echo esc_html($default_option);?></span>
                                <?php endif; ?>
                            </td>
                            <td class="value">
                                <?php
                                wc_dropdown_variation_attribute_options(array(
                                    'options' => $options,
                                    'attribute' => $attribute_name,
                                    'product' => $product,
                                    'is_single' => true
                                ));
                                echo end($attribute_keys) === $attribute_name ? wp_kses_post(apply_filters('woocommerce_reset_variations_link', '<a class="reset_variations" href="#">' . esc_html__('Clear', 'xt-woo-variation-swatches') . '</a>')) : '';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

        </div>
            <div class="single_variation_wrap">
                <?php
                /**
                 * Hook: woocommerce_before_single_variation.
                 */
                do_action('woocommerce_before_single_variation');

                /**
                 * Hook: woocommerce_single_variation. Used to output the cart button and placeholder for variation data.
                 *
                 * @since 2.4.0
                 * @hooked woocommerce_single_variation - 10 Empty div for variation data.
                 * @hooked woocommerce_single_variation_add_to_cart_button - 20 Qty and cart button.
                 */

                do_action('woocommerce_single_variation');

                /**
                 * Hook: woocommerce_after_single_variation.
                 */
                do_action('woocommerce_after_single_variation');
                ?>
            </div>
    <?php endif; ?>

    <?php do_action('woocommerce_after_variations_form'); ?>
</form>

<?php
do_action('woocommerce_after_add_to_cart_form');
