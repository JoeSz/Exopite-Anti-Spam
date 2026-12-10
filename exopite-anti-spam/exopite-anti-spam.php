<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://www.joeszalai.org
 * @since             1.0.0
 * @package           Exopite_Anti_Spam
 *
 * @wordpress-plugin
 * Plugin Name:       Exopite Anti Spam
 * Plugin URI:        https://www.joeszalai.org/exopite/anti-spam
 * Description:       Anti Spam plugin for Contact Form 7 with timestamp, honeypot (random location), token matching, bad/spam word filtering, email and domain blacklist and an image captcha, eg: [easimagecaptcha easimagecaptcha] or [easimagecaptcha icon:6 choose:3].
 * Version:           20261210
 * Author:            Joe Szalai
 * Author URI:        https://www.joeszalai.org
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       exopite-anti-spam
 * Domain Path:       /languages
 * Requires Plugins:  contact-form-7
 * Update URI:        https://github.com/JoeSz/Exopite-Anti-Spam
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'EXOPITE_ANTI_SPAM_VERSION', '20261210' );
define( 'EXOPITE_ANTI_SPAM_URL', plugin_dir_url( __FILE__ ) );
define( 'EXOPITE_ANTI_SPAM_PATH', plugin_dir_path( __FILE__ ) );
define( 'EXOPITE_ANTI_SPAM_FILE', __FILE__ );
define( 'EXOPITE_ANTI_SPAM_PLUGIN_NAME', 'exopite-anti-spam' );
define( 'EXOPITE_ANTI_SPAM_PLUGIN_NICE_NAME', 'Exopite Anti-Spam' );

/**
 * Updates from the GitHub releases (admin screens and the background auto-update).
 *
 * On by default. Switch it off in wp-config.php with
 * define( 'EXOPITE_ANTI_SPAM_UPDATE_CHECKER', false );
 */
if ( ( is_admin() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) && ( ! defined( 'EXOPITE_ANTI_SPAM_UPDATE_CHECKER' ) || EXOPITE_ANTI_SPAM_UPDATE_CHECKER ) ) {
	require_once EXOPITE_ANTI_SPAM_PATH . 'includes/class-exopite-anti-spam-github-updater.php';
	$exopite_anti_spam_updater = new Exopite_Anti_Spam_GitHub_Updater(
		EXOPITE_ANTI_SPAM_FILE,
		EXOPITE_ANTI_SPAM_VERSION,
		'JoeSz/Exopite-Anti-Spam',
		'exopite-anti-spam.zip'
	);
	$exopite_anti_spam_updater->register();
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-exopite-anti-spam-activator.php
 */
function activate_exopite_anti_spam() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-exopite-anti-spam-activator.php';
	Exopite_Anti_Spam_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-exopite-anti-spam-deactivator.php
 */
function deactivate_exopite_anti_spam() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-exopite-anti-spam-deactivator.php';
	Exopite_Anti_Spam_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_exopite_anti_spam' );
register_deactivation_hook( __FILE__, 'deactivate_exopite_anti_spam' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-exopite-anti-spam.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_exopite_anti_spam() {

	$plugin = exopite_anti_spam();
	$plugin->run();

}

/**
 * The running plugin instance (e.g. for tests or other plugins), created on first call.
 *
 * @return Exopite_Anti_Spam
 */
function exopite_anti_spam() {

	static $instance = null;

	if ( null === $instance ) {
		$instance = new Exopite_Anti_Spam();
	}

	return $instance;
}

run_exopite_anti_spam();
