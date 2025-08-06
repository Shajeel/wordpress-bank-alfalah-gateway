=== Bank Alfalah Payment Gateway ===
Contributors: shajeelurrehman
Tags: payment gateway, woocommerce, bank alfalah, pakistan, credit card
Requires at least: 5.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.11
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Integrate Bank Alfalah payment gateway with WooCommerce for seamless online payments in Pakistan.

== Description ==

Bank Alfalah Payment Gateway is a comprehensive WooCommerce payment gateway plugin that enables Pakistani businesses to accept online payments through Bank Alfalah's secure payment infrastructure.

= Features =

* **Multiple Payment Methods**: Support for Credit/Debit Cards, Alfa Wallet, Bank Alfalah Account, BNPL Islamic, Card on Delivery, and JazzCash Wallet
* **Sandbox & Live Modes**: Test your integration safely with sandbox mode before going live
* **Secure Transactions**: Industry-standard encryption and security measures
* **Easy Integration**: Simple setup and configuration process
* **WooCommerce Compatible**: Fully integrated with WooCommerce checkout process
* **IPN Support**: Instant Payment Notification for real-time order status updates
* **Responsive Design**: Works seamlessly on all devices
* **Multi-language Support**: Translation-ready with internationalization support

= Supported Payment Methods =

1. **Credit/Debit Cards**: Accept Visa, MasterCard, and other major cards
2. **Alfa Wallet**: Bank Alfalah's digital wallet solution
3. **Bank Alfalah Account**: Direct bank account payments
4. **BNPL Islamic**: Buy Now Pay Later Islamic financing
5. **Card on Delivery**: Pay with card upon delivery
6. **JazzCash Wallet**: JazzCash mobile wallet payments

= Security Features =

* WordPress security best practices implementation
* Input validation and sanitization
* Nonce verification for form submissions
* XSS and CSRF protection
* Secure API communication
* SSL/TLS encryption

= Requirements =

* WordPress 5.0 or higher
* WooCommerce 3.0 or higher
* PHP 7.4 or higher
* Bank Alfalah merchant account

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/bank-alfalah-gateway` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Go to WooCommerce > Settings > Payments
4. Enable and configure the Bank Alfalah Payment Gateway
5. Enter your Bank Alfalah merchant credentials
6. Test the integration in sandbox mode before going live

== Frequently Asked Questions ==

= Do I need a Bank Alfalah merchant account? =

Yes, you need to have a merchant account with Bank Alfalah to use this payment gateway. Contact Bank Alfalah's merchant services department to set up your account.

= Is this plugin secure? =

Yes, the plugin implements WordPress security best practices including input validation, sanitization, nonce verification, and secure API communication.

= Can I test the payment gateway before going live? =

Yes, the plugin includes a sandbox mode that allows you to test all payment methods without processing real transactions.

= What payment methods are supported? =

The plugin supports Credit/Debit Cards, Alfa Wallet, Bank Alfalah Account, BNPL Islamic, Card on Delivery, and JazzCash Wallet.

= Is the plugin compatible with my theme? =

The plugin is designed to work with any WordPress theme that supports WooCommerce. It follows WordPress coding standards and best practices.

= Can I customize the payment form? =

Yes, the plugin provides hooks and filters that allow you to customize the payment form and functionality according to your needs.

= Does the plugin support multiple currencies? =

The plugin is primarily designed for Pakistani Rupees (PKR) as required by Bank Alfalah. Contact Bank Alfalah for multi-currency support.

= How do I get support? =

For support, please contact the plugin developer at +923474323399 or visit the documentation.

== Screenshots ==

1. Plugin settings page in WooCommerce
2. Payment method selection on checkout
3. Bank Alfalah payment form
4. Order confirmation page

== Changelog ==

= 1.0.11 =
* Fixed security issue with proper output escaping using wp_kses_post()
* Enhanced WordPress security compliance
* Improved form field sanitization and validation
* Updated security best practices implementation
* Better protection against XSS vulnerabilities

= 1.0.10 =
* Fixed JavaScript syntax error with proper quote escaping
* Improved form submission with multiple fallback methods
* Enhanced timing and error handling for form submission
* Updated WordPress compatibility to 6.8
* Fixed JavaScript display issues on frontend
* Improved overall stability and reliability

= 1.0.9 =
* Fixed JavaScript syntax error with proper quote escaping
* Improved form submission reliability
* Enhanced error handling and debugging
* Better timing for form submission attempts

= 1.0.8 =
* Improved form submission with multiple fallback methods
* Enhanced timing and error handling for jQuery("#run").click()
* Better debugging and console logging
* Fixed JavaScript execution issues

= 1.0.7 =
* Fixed JavaScript display issue on frontend
* Separated JavaScript from HTML form to prevent escaping
* Improved output handling to prevent content filter issues
* Enhanced overall user experience

= 1.0.6 =
* Updated plugin version to 1.0.6
* Enhanced payment method selection stability
* Improved JavaScript performance and reliability
* Optimized setInterval functionality for better user experience
* Enhanced compatibility with latest WooCommerce versions
* Fixed minor bugs and improved overall stability

= 1.0.5 =
* Updated plugin version to 1.0.5
* Enhanced payment method selection with automatic selection functionality
* Improved JavaScript integration for better payment method handling
* Added setInterval functionality for consistent payment method selection
* Enhanced user experience with automatic payment method switching
* Fixed payment method selection conflicts with other payment gateways

= 1.0.4 =
* Updated plugin version to 1.0.4
* Enhanced payment method selection functionality
* Improved JavaScript integration for payment method handling
* Added comprehensive documentation updates
* Fixed minor bugs and performance improvements

= 1.0.3 =
* Enhanced security measures and input validation
* Improved nonce verification implementation
* Added comprehensive security documentation
* Fixed WordPress coding standards compliance
* Removed deprecated load_plugin_textdomain() function
* Enhanced error handling and user feedback

= 1.0.2 =
* Added support for JazzCash Wallet payment method
* Enhanced security features
* Improved error handling
* Updated WordPress compatibility
* Fixed minor bugs and improvements

= 1.0.1 =
* Added BNPL Islamic payment method
* Added Card on Delivery payment option
* Enhanced payment form validation
* Improved user experience
* Bug fixes and performance improvements

= 1.0.0 =
* Initial release
* Basic payment gateway functionality
* Support for Credit/Debit Cards, Alfa Wallet, and Bank Alfalah Account
* WooCommerce integration
* Sandbox and live mode support

== Upgrade Notice ==

= 1.0.11 =
This version includes critical security improvements with proper output escaping, enhanced WordPress security compliance, and better protection against XSS vulnerabilities for optimal security and reliability.

== Developer Information ==

= Hooks and Filters =

The plugin provides various hooks and filters for customization:

* `woocommerce_bank_alfalah_icon` - Filter to customize payment gateway icon
* `bank_alfalah_form_fields` - Filter to modify form fields
* `woocommerce_bank_alfalah_form_start` - Action hook before payment form
* `woocommerce_bank_alfalah_form_end` - Action hook after payment form

= File Structure =

```
bank-alfalah-gateway/
├── admin/
│   └── admin.php
├── includes/
│   └── woocommerce.php
├── assets/
│   ├── css/
│   ├── js/
│   └── img/
├── bank-alfalah.php
└── readme.txt
```

= Security Considerations =

The plugin implements comprehensive security measures:

* Input validation and sanitization
* Nonce verification for form submissions
* XSS and CSRF protection
* Secure API communication
* WordPress security best practices

For more information, visit the plugin documentation or contact the developer.

== Support ==

For support and documentation, please contact:

* **Developer**: Shajeel ur Rehman
* **Phone**: +923474323399
* **WhatsApp**: https://wa.me/923474323399
* **Documentation**: Available in the plugin documentation folder

== License ==

This plugin is licensed under the GPL v2 or later.

== Credits ==

Developed by Shajeel ur Rehman for Bank Alfalah Payment Gateway integration with WooCommerce. 