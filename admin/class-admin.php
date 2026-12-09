<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://xplodedthemes.com
 * @since      1.0.0
 *
 * @package    XT_Woo_Variation_Swatches
 * @subpackage XT_Woo_Variation_Swatches/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    XT_Woo_Variation_Swatches
 * @subpackage XT_Woo_Variation_Swatches/admin
 * @author     XplodedThemes
 */
class XT_Woo_Variation_Swatches_Admin
{

	/**
	 * Core class reference.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      XT_Woo_Variation_Swatches    $core    Core Class
	 */
	protected $core;

    /**
     * Var that holds the page types array
     *
     * @since    1.0.0
     * @access   protected
     * @var      array    $types   Types Array
     */
	public static $types = array();

    /**
     * Initialize the backend and define admin hooks
     *
     * @since    1.0.0
     * @param    XT_Woo_Variation_Swatches $core Core Class
     */
	public function __construct(&$core)
	{

		$this->core = $core;

        add_action( 'init', array( $this, 'init_types' ), 0 );
        add_action( 'woocommerce_product_option_terms', array( $this, 'product_option_terms'), 10, 2 );
        add_filter( 'product_attributes_type_selector', array( $this, 'add_attribute_types') );

        // Init modules
        add_filter($this->core->plugin_prefix('modules'), array( $this, 'modules'), 1, 1);

        // Init customizer options
		add_filter($this->core->plugin_prefix('customizer_panels'), array( $this, 'customizer_panels'), 1, 1);
		add_filter($this->core->plugin_prefix('customizer_sections'), array( $this, 'customizer_sections'), 1, 1);
		add_filter($this->core->plugin_prefix('customizer_fields'), array( $this, 'customizer_fields'), 1, 2);

        // Pro builds add their Customizer panel, sections and fields (includes/pro, not in the free build).
        if (file_exists(dirname(__DIR__) . '/includes/pro/class-xt-woovs-pro-admin.php')) {
            require_once dirname(__DIR__) . '/includes/pro/class-xt-woovs-pro-admin.php';
            XT_Woo_Variation_Swatches_Pro_Admin::init();
        }
	}

    /**
     * Initialize the page types before the customizer fields are registered.
     */
    public function init_types() {

        self::$types = apply_filters('xt_woovs_customizer_types', array(
            array(
                'id' => 'single',
                'title' => esc_html__('Single Product', 'xt-woo-variation-swatches'),
                'icon' => 'dashicons-align-left'
            )
        ));
    }

	public function modules($modules) {

        $modules[] = 'add-to-cart';

        return $modules;
    }

	public function customizer_panels($panels)
	{

		$panels[] = array(
			'title' => $this->core->plugin_menu_name(),
			'icon' => 'dashicons-screenoptions'
		);

		foreach (self::$types as $type) {

			$panels[] = array(
                'id' => $type['id'],
				'title' => $type['title'],
				'icon' => $type['icon']
			);
		}

		return $panels;
	}

	public function customizer_sections($sections)
	{

		$sections[] = array(
			'id' => 'swatch-global',
			'title' => esc_html__('Global Settings', 'xt-woo-variation-swatches'),
            'icon' => 'dashicons-admin-generic',
        );

		foreach (self::$types as $_type) {

			$type = $_type['id'];

			$type_sections = array();

			$type_sections[] = array(
				'id' => $type . '-swatch-general',
				'title' => esc_html__('General Swatch Settings', 'xt-woo-variation-swatches'),
				'panel' => $type,
				'icon' => 'dashicons-admin-generic'
			);

            $type_sections[] = array(
                'id' => $type . '-swatch-styling',
                'title' => esc_html__('General Look & Feel', 'xt-woo-variation-swatches'),
                'panel' => $type,
                'icon' => 'dashicons-admin-settings'
            );

            $type_sections[] = array(
				'id' => $type . '-swatch-label',
				'title' => esc_html__('Label Swatch Settings', 'xt-woo-variation-swatches'),
				'panel' => $type,
				'icon' => 'dashicons-editor-bold'
			);

			$type_sections[] = array(
				'id' => $type . '-swatch-color',
				'title' => esc_html__('Color Swatch Settings', 'xt-woo-variation-swatches'),
				'panel' => $type,
				'icon' => 'dashicons-admin-appearance'
			);

			$type_sections[] = array(
				'id' => $type . '-swatch-image',
				'title' => esc_html__('Image Swatch Settings', 'xt-woo-variation-swatches'),
				'panel' => $type,
				'icon' => 'dashicons-format-image'
			);

			$sections = array_merge($sections, apply_filters('xt_woovs_customizer_type_sections', $type_sections, $type));
		}

		return $sections;
	}

	public function customizer_fields($fields, $customizer)
	{
		require $this->customizer_fields_file('swatch-global.php');

		foreach (self::$types as $_type) {

			$type = $_type['id'];
			$element_prefix = '.xt_woovs-' . $type . '-product';
			$page_prefix = '.xt_woovs-' . $type;

			$files = apply_filters('xt_woovs_customizer_field_files', array('swatch-general.php', 'swatch-styling.php', 'swatch-label.php', 'swatch-color.php', 'swatch-image.php'), $type);

			foreach ($files as $file) {
				$path = $this->customizer_fields_file($file);
				if ($path) {
					require $path;
				}
			}
		}

		return $fields;
	}

	/**
	 * A Customizer fields file: the Pro build's copy (includes/pro/customizer, Free and Pro fields) when
	 * it has one, else the free one (admin/customizer). Free builds do not contain includes/pro.
	 *
	 * @param string $file File name.
	 * @return string Path, or '' when neither exists.
	 */
	protected function customizer_fields_file($file)
	{
		foreach (array('includes/pro/customizer/fields', 'admin/customizer/fields') as $dir) {
			$path = $this->core->plugin_path($dir, $file);
			if (file_exists($path)) {
				return $path;
			}
		}

		return '';
	}

	public function get_product_attributes_options($types = null, $allowEmpty = false) {

		$attributes = function_exists('wc_get_attribute_taxonomies') ? wc_get_attribute_taxonomies() : array();

		$options = array();
		foreach($attributes as $attribute) {

		    if(!empty($types) && !in_array($attribute->attribute_type, $types)) {
		        continue;
            }

			$options['pa_'.$attribute->attribute_name] = $attribute->attribute_label;
		}

		return $options;
	}

	public function types_default_values($type, $single_value, $archive_value) {

		return $type === 'single' ? $single_value : $archive_value;
	}

    /**
     * Add extra attribute types
     * Add color, image and label type
     *
     * @param array $types
     *
     * @return array
     */
    public function add_attribute_types( $types ) {

        if(!empty($_POST['action']) && $_POST['action'] === 'woocommerce_save_attributes') {
            return $types;
        }

        $types = array_merge( $types, $this->core->types );

        return $types;
    }


    /**
     * Get attribute's properties
     *
     * @param string $taxonomy
     *
     * @return object
     */
    public function get_tax_attribute( $taxonomy ) {
        global $wpdb;

	    $cache_key = $this->core->plugin_short_prefix('get_tax_attribute_'. $taxonomy);
	    $attr = wp_cache_get( $cache_key );

	    if ( false === $attr ) {
		    $attr = substr( $taxonomy, 3 );

		    $attr = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM " . $wpdb->prefix . "woocommerce_attribute_taxonomies WHERE attribute_name = %s", $attr ) );

		    wp_cache_set( $cache_key, $attr );
	    }

        return $attr;
    }


    /**
     * Add selector for extra attribute types
     *
     * @param $taxonomy
     * @param $index
     */
    public function product_option_terms( $taxonomy, $index ) {
        if ( ! array_key_exists( $taxonomy->attribute_type, xt_woo_variation_swatches()->types ) ) {
            return;
        }

        $taxonomy_name = wc_attribute_taxonomy_name( $taxonomy->attribute_name );
        global $thepostid;
        ?>

        <select multiple="multiple" data-placeholder="<?php esc_attr_e( 'Select terms', 'xt-woo-variation-swatches' ); ?>" class="multiselect attribute_values wc-enhanced-select" name="attribute_values[<?php echo esc_attr($index); ?>][]">
            <?php

            $all_terms = get_terms( array_merge( array( 'taxonomy' => $taxonomy_name ), apply_filters( 'woocommerce_product_attribute_terms', array( 'orderby' => 'name', 'hide_empty' => false ) ) ) );
            if ( $all_terms ) {
                foreach ( $all_terms as $term ) {
                    echo '<option value="' . esc_attr( $term->term_id ) . '" ' . selected( has_term( absint( $term->term_id ), $taxonomy_name, $thepostid ), true, false ) . '>' . esc_attr( apply_filters( 'woocommerce_product_attribute_term_name', $term->name, $term ) ) . '</option>';
                }
            }
            ?>
        </select>
        <button class="button plus select_all_attributes"><?php esc_html_e( 'Select all', 'xt-woo-variation-swatches' ); ?></button>
        <button class="button minus select_no_attributes"><?php esc_html_e( 'Select none', 'xt-woo-variation-swatches' ); ?></button>

        <?php
    }


}
