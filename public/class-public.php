<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://xplodedthemes.com
 * @since      1.0.0
 *
 * @package    XT_Woo_Variation_Swatches
 * @subpackage XT_Woo_Variation_Swatches/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    XT_Woo_Variation_Swatches
 * @subpackage XT_Woo_Variation_Swatches/public
 * @author     XplodedThemes
 */
class XT_Woo_Variation_Swatches_Public {

	/**
	 * Core class reference.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      XT_Woo_Variation_Swatches    $core    Core Class
	 */
	private $core;

	/**
	 * Initialize the frontend and define public hooks
	 *
	 * @since    1.0.0
	 * @param    XT_Woo_Variation_Swatches $core Core Class
	 */
	public function __construct( &$core ) {

		$this->core = $core;

        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );

        add_filter( 'body_class', array( $this, 'body_class' ) );

        add_filter( 'woocommerce_dropdown_variation_attribute_options_html', array( $this, 'variation_attribute_options_html'), 100, 2 );
        add_filter( 'xt_woovs_swatch_html', array( $this, 'swatch_html'), 5, 6 );
        add_filter( 'xt_woovs_swatch_meta_html', array( $this, 'swatch_meta_html'), 5, 4 );

        add_filter( 'woocommerce_ajax_variation_threshold', array( $this, 'woocommerce_ajax_variation_threshold'), 999 );

        add_filter( 'woocommerce_reset_variations_link', array( $this, 'reset_variations_link' ), 20 );

        // This is a backup plan. Templates are already being overridden via function_exists.
        // However, in case another plugin is already overriding the function, we need to override the template it self.
        if(!is_admin()) {
            add_filter('wc_get_template', array($this, 'woocommerce_override_variable_template'), 10, 5);
        }

        add_filter('woocommerce_gallery_image_size', array( $this, 'woocommerce_gallery_image_size'), 10, 1);

        // XT Framework 3.0.0.45 shared swatches and gallery: other XT plugins (Product Add-ons) follow
        // these swatch settings and swap the photo the same way. Framework hooks only, no plugin calls.
        add_filter('xtfw_swatch_profile', array( $this, 'swatch_profile'), 10, 1);
        add_action('wp_enqueue_scripts', array( $this, 'enqueue_shared_gallery'), 20);

        // Pro builds add their storefront features from includes/pro (not in the free build).
        if (file_exists(dirname(__DIR__) . '/includes/pro/class-xt-woovs-pro-public.php')) {
            require_once dirname(__DIR__) . '/includes/pro/class-xt-woovs-pro-public.php';
            new XT_Woo_Variation_Swatches_Pro_Public($this, $this->core);
        }
    }

    /**
     * Publish the product-page swatch look as XT Framework's shared swatch profile, so add-on
     * swatches (XT Product Add-ons) match the variation swatches exactly.
     *
     * @param array $profile Profile so far (empty when nobody leads).
     * @return array
     */
    public function swatch_profile( $profile ) {

        if ( ! empty( $profile['source'] ) || ! $this->enabled( 'single' ) ) {
            return $profile;
        }

        $shapes = array(
            'xt_woovs-round'        => 'circle',
            'xt_woovs-round_corner' => 'rounded',
            'xt_woovs-square'       => 'square',
        );
        $shape    = (string) xt_woovs_option( 'single_color_swatch_style', 'xt_woovs-round' );
        $behavior = (string) xt_woovs_option( 'single_swatch_behavior', 'blur-cross' );
        $tooltip  = (string) xt_woovs_option( 'single_color_swatch_tooltip', 'disabled' );
        $url      = method_exists( $this->core, 'plugin_admin_url' ) ? $this->core->plugin_admin_url() . '#/settings' : '';

        return array(
            'source'          => 'xt-woo-variation-swatches',
            'settings_url'    => $url,
            'shape'           => isset( $shapes[ $shape ] ) ? $shapes[ $shape ] : 'circle',
            'size'            => (int) xt_woovs_option( 'single_color_swatch_width', 50 ),
            'border_width'    => 1,
            // The shipped defaults (light grey, black) vanish on dark themes: send '' so the framework's
            // theme-based colours apply; a colour the merchant chose is sent as is.
            'border_color'    => self::own_colour( xt_woovs_option( 'single_color_swatch_border', '' ), array( '#dddddd', '#ddd', '#eaeaea' ) ),
            'ring_color'      => self::own_colour( xt_woovs_option( 'single_color_swatch_border_selected', '' ), array( '#000000', '#000' ) ),
            'ring_width'      => 2,
            'ring_gap'        => 0,
            'label_min_width' => (int) xt_woovs_option( 'single_label_swatch_min_width', 50 ),
            'label_height'    => (int) xt_woovs_option( 'single_label_swatch_height', 30 ),
            'label_bg'        => (string) xt_woovs_option( 'single_label_swatch_background', '' ),
            'label_fg'        => (string) xt_woovs_option( 'single_label_swatch_color', '' ),
            'tooltip'         => in_array( $tooltip, array( 'text', 'image' ), true ),
            'tooltip_type'    => 'image' === $tooltip ? 'image' : 'text',
            'disabled'        => 'hide' === $behavior ? 'hide' : ( 'blur' === $behavior ? 'blur' : 'cross' ),
            'swap_animation'  => 'fade',
        );
    }

    /**
     * A colour setting for the shared swatch profile: '' (theme default) when unset or still one of
     * the shipped defaults.
     *
     * @param mixed $value    Stored value.
     * @param array $defaults Shipped defaults.
     * @return string
     */
    private static function own_colour( $value, array $defaults ) {

        $value = strtolower( trim( (string) $value ) );

        return in_array( $value, $defaults, true ) ? '' : $value;
    }

    /**
     * Variation images swap through XT Framework's shared gallery (same crossfade and precedence as
     * other XT plugins' image swaps) on product pages, and in shop pages where Quick View opens
     * products. Older frameworks don't have it: WooCommerce's own image update runs.
     */
    public function enqueue_shared_gallery() {

        if ( ! function_exists( 'xtfw_enqueue_product_gallery' ) || ! function_exists( 'is_product' ) || ! $this->enabled( 'single' ) ) {
            return;
        }

        if ( is_product() || ( function_exists( 'xt_woo_quick_view' ) && ( is_shop() || is_product_taxonomy() ) ) ) {
            xtfw_enqueue_product_gallery();
        }
    }

    public function enabled($type = null) {

        $type = empty($type) ? xt_woovs_swatch_type() : $type;

        $default_value = $this->core->backend()->types_default_values($type, true, false);
        $enabled = xt_woovs_option($type.'_swatches_enabled', $default_value);

        return apply_filters('xt_woovs_swatches_enabled', $enabled, $type);
    }

    public function woocommerce_override_variable_template($template, $template_name, $args, $template_path, $default_path) {

	    if(!xt_woovs_enabled_in_quick_views()) {
            return $template;
        }

	    // Product pages (Pro builds extend this from includes/pro).
	    if(!apply_filters('xt_woovs_override_template', xt_woovs_is_single_product(), $template_name)) {
	        return $template;
        }

	    if($template_name === 'single-product/add-to-cart/variable.php') {

            $template = $this->core->get_template('variable', $args, null, true);

	    }else if($template_name === 'composited-product/variable-product.php') {

            $template = $this->core->get_template('composite-variable',$args, null, true);

        }else if($template_name === 'single-product/bundled-product-variable.php') {

            $template = $this->core->get_template('bundle-variable', $args, null, true);
        }

	    return $template;
    }

    public function woocommerce_gallery_image_size($size) {

	    if(xt_woovs_is_single_product()) {

	        return $size;
        }

	    return 'woocommerce_thumbnail';
    }

    /**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in XT_Woo_Variation_Swatches_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The XT_Woo_Variation_Swatches_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

        wp_enqueue_style(
            $this->core->plugin_slug(),
            // Pro builds load their own stylesheet (includes/pro/assets).
            apply_filters( 'xt_woovs_frontend_style_url', $this->core->plugin_url( 'public/assets/css', 'frontend.css' ) ),
            array(),
            $this->core->plugin_version(),
            'all'
        );
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in XT_Woo_Variation_Swatches_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The XT_Woo_Variation_Swatches_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

        wp_register_script(
        	$this->core->plugin_slug(),
	        // Pro builds load their own script (includes/pro/assets).
	        apply_filters( 'xt_woovs_frontend_script_url', $this->core->plugin_url( 'public/assets/js', 'frontend'.XTFW_SCRIPT_SUFFIX.'.js' ) ),
	        array( 'jquery'),
            $this->core->plugin_version(),
	        false );

        $vars = apply_filters( 'xt_woovs_frontend_vars', array() );

        if ( ! empty( $vars ) ) {
            wp_localize_script( $this->core->plugin_slug(), 'XT_WOOVS', $vars );
        }
        wp_enqueue_script($this->core->plugin_slug());
	}


    public function body_class( $classes ) {

        if (is_product()) {

            $classes[] = 'xt_woovs-single';
        }

        if($this->enabled('single')) {

            $classes[] = 'xt_woovs-single-enabled';
        }

        return $classes;
    }

    public function get_form_classes() {

        $is_single_product = xt_woovs_is_single_product();

        $form_classes = array();

        if ($is_single_product) {

            $form_classes[] = 'xt_woovs-single-product';
        }

        $form_classes = apply_filters('xt_woovs_form_classes', $form_classes);

        return implode(" ", $form_classes);
    }

    public function get_wrap_classes() {

        $is_single_product = xt_woovs_is_single_product();

        $wrap_classes = array('xt_woovs-swatches-wrap');

        $wrap_classes[] = 'xt_woovs-align-' . xt_woovs_type_option('swatches_align', 'left');
        $wrap_classes[] = 'xt_woovs-reset-' . xt_woovs_type_option('variation_reset', 'visible');
        $wrap_classes[] = 'xt_woovs-behavior-hide';

        if(xt_woovs_type_option_bool('enable_deselect', true)) {
            $wrap_classes[] = 'xt_woovs-enable-deselect';
        }

        if(xt_woovs_type_option_bool('auto_select_first', true)) {
            $wrap_classes[] = 'xt_woovs-auto-select';
        }

	    if(xt_woovs_type_option_bool('auto_select_first_on_select', true)) {
		    $wrap_classes[] = 'xt_woovs-auto-select-on-select';
	    }

        if ($is_single_product) {

            $wrap_classes[] = 'xt_woovs-attr-label-inherit';
        }

        $wrap_classes = apply_filters('xt_woovs_wrap_classes', $wrap_classes);

        return implode(" ", $wrap_classes);
    }

    /**
     * The "Clear" link is display:none until the script finds a choice and shows it, which pushed
     * everything below it down once the page had painted (layout shift) on products that open with
     * a choice made. When the form starts with one (default attributes, or attribute_* in the URL,
     * as WooCommerce reads them), the link is printed already shown; WooCommerce keeps it
     * visibility: hidden until its script runs, so its room is there from the first paint.
     *
     * @param string $link Reset link HTML.
     * @return string
     */
    public function reset_variations_link( $link ) {

        global $product;

        if ( ! is_string( $link ) || ! ( $product instanceof WC_Product ) || ! $product->is_type( 'variable' ) || false !== strpos( $link, 'xt_woovs-reset-visible' ) ) {
            return $link;
        }

        foreach ( array_keys( $product->get_variation_attributes() ) as $attribute ) {
            $key = 'attribute_' . sanitize_title( $attribute );
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only, as WooCommerce does.
            $selected = isset( $_REQUEST[ $key ] ) ? wc_clean( wp_unslash( $_REQUEST[ $key ] ) ) : $product->get_variation_default_attribute( $attribute );
            if ( is_string( $selected ) && '' !== $selected ) {
                return preg_replace( '/class="reset_variations\b/', 'class="reset_variations xt_woovs-reset-visible', $link, 1 );
            }
        }

        return $link;
    }

    public function woocommerce_ajax_variation_threshold($qty) {

	    if($this->enabled()) {
            $disable_threshold = xt_woovs_option_bool('disable_ajax_variation_threshold', false);
            if($disable_threshold) {
                $qty = 9999999999;
            }else {
                $qty = xt_woovs_option('ajax_variation_threshold', $qty);
            }
        }

        return $qty;
    }

    /**
	 * Filter function to add swatches bellow the default selector
	 *
	 * @param $html
	 * @param $args
	 *
	 * @return string
	 */
	public function variation_attribute_options_html( $html, $args ) {

	    if(!xt_woovs_enabled_in_quick_views()) {
	        return $html;
        }

        if(!$this->enabled()) {
            return $html;
        }

        $swatches  = '';

        $product   = $args['product'];
        $attribute = $args['attribute'];
		$options   = $args['options'];

        $attr      = $this->core->backend()->get_tax_attribute( $attribute );

		$class     = isset($attr->attribute_type) ? "variation-selector variation-select-{$attr->attribute_type}" : '';

		$product_swatch_options = $product->get_meta('_xt_woovs_swatch_type_options', true);

		if ( empty( $options ) && ! empty( $product ) && ! empty( $attribute ) ) {
			$attributes = $product->get_variation_attributes();
			$options    = $attributes[ $attribute ];
		}else{
            $attributes = null;
        }

		if ( ! empty( $options ) ) {

            $is_single = isset($args["is_single"]) ? $args["is_single"] : false;

            $slug = sanitize_title( $attribute );
            $key = md5( $slug );

            if($product && taxonomy_exists( $attribute ) ) {

                // Get terms if this is a taxonomy - ordered. We need the names too.
				$terms = wc_get_product_terms( $product->get_id(), $attribute, array( 'fields' => 'all' ) );

                foreach ( $terms as $term ) {

					if ( in_array( $term->slug, $options ) ) {

						$meta_key = md5( $term->slug );
                        $selected = sanitize_title( $args['selected'] ) == $term->slug ? 'selected' : '';

                        // Check if product has quick attributes with custom swatches, if yes use those instead.
                        $meta_values = $this->get_global_attribute_term_options($args, $attr, $term, $product_swatch_options, $key, $meta_key);

                        $swatches .= apply_filters( 'xt_woovs_swatch_html', '', $term, $attributes, $product, $meta_values, $selected );
					}
				}

			}else {

                foreach ($options as $option) {

                    $meta_key = (md5(sanitize_title(strtolower($option))));

                    $selected = (sanitize_title($args['selected']) === sanitize_title($option)) ? 'selected' : '';

                    // Check if product has quick attributes with custom swatches, if yes use those instead.
                    $meta_values = $this->get_quick_attribute_term_options($args, $attr, $option, $product_swatch_options, $key, $meta_key);

                    $swatches .= apply_filters('xt_woovs_swatch_meta_html', '', $option, $meta_values, $selected);

                }

			}

			if ( ! empty( $swatches ) ) {

				$class .= !empty($class) ? $class.' ' : $class;
				$class .= 'xt_woovs-hidden';

				$swatches_classes[] = 'xt_woovs-swatches';

				$swatches_classes = apply_filters('xt_woovs_classes', $swatches_classes, $args);
				$swatches_classes = implode(" ", $swatches_classes);

				// $swatches output has been sanitized earlier via below function "get_label_swatch_html", "get_color_swatch_html", "get_image_swatch_html"

                $swatches = '<ul class="' . esc_attr($swatches_classes) . '">' . $swatches . '</ul>';

				// $html value is the result of a woocommerce filter "woocommerce_dropdown_variation_attribute_options_html" already sanitized.
                // The filter is defined in class-core.php
                // We are simply wrapping the result.
				$html = '<div class="' . esc_attr( $class ) . '">' . $html . '</div>' . $swatches;
			}

		}

		return $html;
	}

    public function get_global_attribute_term_options(&$args, &$attr, &$term, &$product_swatch_options, $key, $meta_key) {

        $meta_values = $this->get_quick_attribute_term_options($args, $attr, $term->slug, $product_swatch_options, $key, $meta_key, false, $term);

        $overridden = !empty($meta_values['value']);

        $meta_values['type'] =  !empty( $meta_values['type'] ) ? $meta_values['type'] : $attr->attribute_type;

        $type = $meta_values['type'];

        if ($type === 'color') {

            if(empty($meta_values['value'])) {
                $meta_values['value'] = get_term_meta($term->term_id, 'color', true);
            }
        } else if ($type === 'image') {

            if(empty($meta_values['value'])) {
                $meta_values['value'] = get_term_meta($term->term_id, 'image', true);
            }

            if(!empty($meta_values['value'])) {
                $meta_values['value'] = wp_attachment_is_image($meta_values['value']) ? $meta_values['value'] : null;
            }
        }

        if(!$overridden) {
            $this->swatch_type_override($meta_values, $args, $attr, $term->slug, true);
        }

        return $meta_values;
    }

	public function get_quick_attribute_term_options(&$args, &$attr, &$option, &$product_swatch_options, $key, $meta_key, $enable_auto_convert = true, $term = null) {

        $attribute_slug = sanitize_title($args['attribute']);
        $variations = $this->get_product_variations($args['product']);

        $meta_values = array(
            'type' => !empty($attr->attribute_type) ? $attr->attribute_type : null,
            'value' => null,
            'style' => null,
            'image' => null
        );

        $product_attr_options = null;
        $product_attr_term_options = null;

        // Pro: swatches set on the product itself (includes/pro).
        do_action_ref_array('xt_woovs_product_term_options', array(&$meta_values, &$product_attr_options, &$product_attr_term_options, $product_swatch_options, $key, $meta_key));

        extract($meta_values);
        /** @var $type */
        /** @var $value */
        /** @var $image */
        /** @var $style */

        if($enable_auto_convert && empty($meta_values['value'])) {
            $this->swatch_type_override($meta_values, $args, $attr, $option);
            $type = $meta_values['type'];
        }

        if ($type === 'color') {

            $meta_values['image'] = $this->get_variation_color_image($variations, $attribute_slug, $option);
            $meta_values['style'] = $this->get_option_value($product_attr_options, $product_attr_term_options, 'color_swatch_style', 'xt_woovs-round', $term);

        } else if ($type === 'image') {

            $meta_values['image'] = $meta_values['value'];
            $meta_values['style'] = $this->get_option_value($product_attr_options, $product_attr_term_options, 'image_swatch_style', 'xt_woovs-round_corner', $term);

        } else if ($type === 'label') {

            $meta_values['image'] = $this->get_variation_color_image($variations, $attribute_slug, $option);
            $meta_values['style'] = $this->get_option_value($product_attr_options, $product_attr_term_options, 'label_swatch_style', 'xt_woovs-square', $term);

        }

        // Pro builds add their swatch options (includes/pro).
        return apply_filters('xt_woovs_term_meta_values', $meta_values, $product_attr_options, $product_attr_term_options, $term);
    }

    public function get_option_value(&$product_attr_options, &$product_attr_term_options, $key, $default, $term) {

	    // Product Level Attribute Term / Individual Swatch Options
        if (!empty($product_attr_term_options[$key])) {

            return $product_attr_term_options[$key];

        }else{

            // Product Level Attribute Swatch Options
            if(!empty($product_attr_options[$key])) {

                return $product_attr_options[$key];

            }else{

                // Global Attribute Term Level Swatch Options
                if(!empty($term)) {

                    $attr_term_option_value = get_term_meta($term->term_id, $key, true);

                    if (!empty($attr_term_option_value)) {

                        return $attr_term_option_value;
                    }
                }

            }
        }

        // Global Customizer Swatch Options
        return xt_woovs_type_option($key, $default);
    }

    public function swatch_type_override(&$meta_values, &$args, &$attr, $option, $is_term = false) {

        extract($meta_values);
        /** @var $type */
        /** @var $value */
        /** @var $image */
        /** @var $style */

        if((empty($type) || $type === 'select') && !empty(xt_woovs_type_option('other_to_label', true))) {

            $meta_values['value'] =  '';
            $meta_values['type'] = 'label';
        }

	    if($type === 'image' && !empty($value)) {
            return false;
        }

        // A settings preview frame on a "colour swatches" state keeps colours as colours.
        $keep_colours = class_exists( 'XT_Woo_Variation_Swatches_V3' ) && XT_Woo_Variation_Swatches_V3::preview_keeps_colours();

        if(!$keep_colours && !empty(xt_woovs_type_option('color_to_image', true))){

            $attribute = $args['attribute'];
            $attribute_slug = sanitize_title($attribute);
            $attribute = $is_term ? $attr->attribute_name : $attribute;
            $variations = $this->get_product_variations($args['product']);

            $custom_attributes = xt_woovs_type_option('color_to_image_custom_attributes', array());
            $custom_attributes = XT_Framework_Customizer_Helpers::repeater_fields_string_to_array($custom_attributes);

            if(empty($type) || $type === 'select') {

                $attribute = strtolower($attribute);
                $has_color = (strpos($attribute, 'color') !== false);
                $has_image = (strpos($attribute, 'image') !== false);

                if((xt_woovs_search_attributes($custom_attributes, 'attribute', $attribute) !== null) || $has_color || $has_image) {

                    $new_value = $this->get_variation_color_image($variations, $attribute_slug, $option);
                    $meta_values['type'] = !empty($new_value) ? 'image' : $type;
                    $meta_values['value'] = !empty($new_value) ? $new_value : $meta_values['value'];
                }

            }else if(in_array($type, array('color', 'image'))){

                $new_value = $this->get_variation_color_image($variations, $attribute_slug, $option);
                $meta_values['type'] = !empty($new_value) ? 'image' : $type;
                $meta_values['value'] = !empty($new_value) ? $new_value : $meta_values['value'];

            }

        }

    }

    public function get_variation_color_image(&$variations, $attribute_slug, $option) {

		$attribute_key = 'attribute_'.$attribute_slug;

		foreach($variations as $variation) {

			if(!empty($variation['attributes'][$attribute_key]) && $variation['attributes'][$attribute_key] === $option) {

				return $variation["image_id"];
			}
		}
	}

	/**
	 * Print HTML of a single swatch
	 *
	 * @param $html
	 * @param $option
	 * @param $meta_values
	 * @param $selected
	 *
	 * @return string
	 */
	public function swatch_meta_html( $html, $option, $meta_values = array(), $selected = null ) {

		extract($meta_values);
        /** @var $type */
        /** @var $value */
        /** @var $image */
        /** @var $style */

		switch ( $type ) {

			case 'color':

				$html = $this->get_color_swatch_html($option, $option, $value, $meta_values, $selected, $style);

				break;

			case 'image':

				$html = $this->get_image_swatch_html($option, $option, $value, $meta_values, $selected, $style);

				break;

			case 'label':

				$html = $this->get_label_swatch_html($option, $option, $meta_values, $selected, $style);

				break;
		}

		return $html;
	}

	/**
	 * Print HTML of a single swatch
	 *
	 * @param $html
	 * @param $term
     * @param $attributes
     * @param $product
     * @param $meta_values
	 * @param $selected
	 *
	 * @return string
	 */
	public function swatch_html( $html, $term, $attributes, $product, $meta_values = array(), $selected = null) {

        $option  = esc_html( apply_filters( 'woocommerce_variation_option_name', $term->name, $term, $attributes, $product ) );
        $slug = $term->slug;

        extract($meta_values);
        /** @var $type */
        /** @var $value */
        /** @var $image */
        /** @var $style */

		switch ( $type ) {

			case 'color':

				$html = $this->get_color_swatch_html($slug, $option, $value, $meta_values, $selected, $style);

				break;

			case 'image':

                $html = $this->get_image_swatch_html($slug, $option, $value, $meta_values, $selected, $style);

				break;

			case 'label':

				$html = $this->get_label_swatch_html($slug, $option, $meta_values, $selected, $style);

				break;

		}

		return $html;
	}

	/**
	 * Extra swatch markup added by Pro builds (includes/pro). Empty in the free build.
	 *
	 * @param string $kind color, image or label.
	 * @param array  $data The swatch's meta values.
	 * @param string $name Swatch name.
	 * @param string $slug Swatch slug.
	 * @return array class, attributes, before, after.
	 */
	public function swatch_extra($kind, $data, $name, $slug) {

        return wp_parse_args(
            apply_filters('xt_woovs_swatch_extra', array(), $kind, (array) $data, $name, $slug),
            array('class' => '', 'attributes' => '', 'before' => '', 'after' => '')
        );
    }

	public function get_color_swatch_html($slug, $name, $color, $data, $selected, $style) {

        if(empty($color)) {
            $color = '#eaeaea';
        }

        $extra = $this->swatch_extra('color', $data, $name, $slug);

		return sprintf(
			'<li class="swatch swatch-color swatch-%s %s %s%s" title="%s" data-value="%s"%s>%s<span class="swatch-inner swatch-color-inner"><span class="swatch-color-inner-inner" style="background-color:%s;"></span></span>%s</li>',
			esc_attr( $slug ),
            esc_attr( $selected ),
            esc_attr( $style ),
            esc_attr( $extra['class'] ),
			esc_attr( $name ),
			esc_attr( $slug ),
            $extra['attributes'],
            $extra['before'],
			esc_attr( $color ),
            $extra['after']
		);
	}

	public function get_image_swatch_html($slug, $name, $image, $data, $selected, $style) {

        $size = xt_woovs_type_option('image_swatch_size');
        $image = $this->image_id_to_src($image, array($size, $size));

        $extra = $this->swatch_extra('image', $data, $name, $slug);

		return sprintf(
			'<li class="swatch swatch-image swatch-%s %s %s%s" title="%s" data-value="%s"%s>%s<span class="swatch-inner swatch-image-inner"><img src="%s" alt="%s"></span>%s</li>',
			esc_attr( $slug ),
            esc_attr( $selected ),
            esc_attr( $style ),
            esc_attr( $extra['class'] ),
			esc_attr( $name ),
			esc_attr( $slug ),
            $extra['attributes'],
            $extra['before'],
			esc_url( $image ),
			esc_attr( $name ),
            $extra['after']
		);
	}

	public function get_label_swatch_html($slug, $name, $data, $selected, $style) {

        $flex_mode = xt_woovs_type_option_bool('label_swatch_flex_mode');
        $flex_mode_class = $flex_mode ? 'xt_woovs-swatch-flex' : '';

        $extra = $this->swatch_extra('label', $data, $name, $slug);

        return sprintf(
			'<li class="swatch swatch-label swatch-%s %s %s %s%s" title="%s" data-value="%s"%s><span class="swatch-inner swatch-label-inner">%s</span></li>',
			esc_attr( $slug ),
            esc_attr( $selected ),
            esc_attr( $style ),
            esc_attr( $flex_mode_class ),
            esc_attr( $extra['class'] ),
			esc_attr( $name ),
			esc_attr( $slug ),
            $extra['attributes'],
			esc_html( $name )
		);
	}

    /**
     * Image id to src
     *
     * @param int $id
     * @param string|array $size
     *
     * @return string
     */
    public function image_id_to_src($id, $size = 'woocommerce_thumbnail') {

        $image = $id ? wp_get_attachment_image_src( $id, $size ) : '';
        $image = $image ? $image[0] : $this->core->plugin_url('admin/assets/images', 'placeholder.png');

        return apply_filters("xt_woovs_image_id_to_src", $image, $size, $id);
    }

    /**
     *
     * Get product variations
     *
     * @param $product
     *
     * @return array
     */
    public function get_product_variations($product) {

		$cache_key = 'xt_woovs_product_variations_'.$product->get_ID();

        return $this->core->cache()->result($cache_key, function() use($product) {

		    return $product->get_available_variations();
        });

	}
}
