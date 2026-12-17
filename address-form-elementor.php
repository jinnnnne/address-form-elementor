<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @since             1.0.0
 * @package           Address_Form_Elementor
 *
 * @wordpress-plugin
 * Plugin Name:       Address Form For Elementor
 * Description:       Adds dependent Vietnam province and district dropdowns to Elementor Pro forms.
 * Version:           1.0.1
 * Author:            MT
 * License:           GPL-2.0+
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       address-form-elementor
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Plugin version.
 */
define( 'ADDRESS_FORM_ELEMENTOR_VERSION', '1.0.1' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-address-form-elementor-activator.php
 */
function activate_address_form_elementor() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-address-form-elementor-activator.php';
	Address_Form_Elementor_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-address-form-elementor-deactivator.php
 */
function deactivate_address_form_elementor() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-address-form-elementor-deactivator.php';
	Address_Form_Elementor_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_address_form_elementor' );
register_deactivation_hook( __FILE__, 'deactivate_address_form_elementor' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-address-form-elementor.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_address_form_elementor() {

	$plugin = new Address_Form_Elementor();
	$plugin->run();

}
run_address_form_elementor();
