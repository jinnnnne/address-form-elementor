<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    Address_Form_Elementor
 * @subpackage Address_Form_Elementor/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Address_Form_Elementor
 * @subpackage Address_Form_Elementor/public
 * @author     MT <phamminhtoi0802@gmail.com>
 */
class Address_Form_Elementor_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		if ( ! $this->has_elementor_content() ) {
			return;
		}

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Address_Form_Elementor_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Address_Form_Elementor_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/address-form-elementor-public.css', array(), $this->version, 'all' );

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
		 * defined in Address_Form_Elementor_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Address_Form_Elementor_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		$script_path = plugin_dir_path( __FILE__ ) . 'js/address-form-elementor-public.js';
		$script_url  = plugin_dir_url( __FILE__ ) . 'js/address-form-elementor-public.js';
		$version     = file_exists( $script_path ) ? (string) filemtime( $script_path ) : $this->version;

		wp_enqueue_script( $this->plugin_name, $script_url, array( 'jquery' ), $version, true );
		wp_localize_script(
			$this->plugin_name,
			'addressFormElementorSettings',
			array(
				'locationsUrl' => 'https://provinces.open-api.vn/api/v2/?depth=2',
				'cityPlaceholder' => __( 'Chọn Tỉnh/Thành', 'address-form-elementor' ),
				'districtPlaceholder' => __( 'Chọn Phường/Xã', 'address-form-elementor' ),
			)
		);

	}

	/**
	 * Check whether Elementor content is present on the current page.
	 *
	 * @return bool Whether Elementor content is present.
	 */
	private function has_elementor_content() {
		return class_exists( '\\Elementor\\Plugin' )
			&& isset( \Elementor\Plugin::$instance->frontend )
			&& method_exists( \Elementor\Plugin::$instance->frontend, 'has_elementor_in_page' )
			&& \Elementor\Plugin::$instance->frontend->has_elementor_in_page();
	}

}
