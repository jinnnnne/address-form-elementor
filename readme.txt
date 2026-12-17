=== Address Form for Elementor ===
Contributors: mt
Tags: elementor, forms, address, vietnam, provinces
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add dependent province and district dropdowns for Vietnam to Elementor Pro forms.

== Description ==

This plugin enhances Elementor Pro Forms that contain fields with the IDs `city` and `district`. It adds Vietnam province/city and district dropdowns and submits the selected names through the original fields.

Elementor and Elementor Pro must be installed and active. The plugin retrieves the province and district list from the provinces.open-api.vn service when a matching form is displayed. See the External services section for details.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/address-form-elementor` directory, or install the ZIP through the Plugins screen.
2. Activate the plugin through the Plugins screen.
3. In an Elementor Pro form, add two fields with the field IDs `city` and `district`.

== Frequently Asked Questions ==

= Which form fields are enhanced? =

Elementor Pro form fields whose IDs are `city` and `district`.

= Does this plugin support another country? =

No. The location list currently contains Vietnam provinces/cities and districts.

== External services ==

This plugin requests the Vietnam province and district list from the provinces.open-api.vn API when a page containing a matching Elementor Pro form is viewed. The request sends no form submissions or personal data. The visitor's IP address and standard HTTP request metadata are visible to the service as part of the request.

Service: https://provinces.open-api.vn/
Terms: https://provinces.open-api.vn/

== Changelog ==

= 1.0.1 =
* Add WordPress.org readme metadata and document the location API.
* Load front-end code only when Elementor and Elementor Pro are active.
* Improve form field handling and translated dropdown labels.

= 1.0.0 =
* Initial release.
