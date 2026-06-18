<?php
/**
 * Base Controller Class
 *
 * This class serves as the base controller for the Strongetic - Count Page Visits plugin.
 * It is designed to prevent naming conflicts with other plugins.
 *
 * @package Strongetic - Count Page Visits
 * @subpackage Inc\Base
 * @since 1.0.0
 */

namespace StrCPVisits_Inc\Base;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Base_Controller {


	/**
	 * Plugin Path
	 *
	 * The filesystem path to the root directory of the plugin.
	 *
	 * @var string
	 */
	public $plugin_path;


	/**
	 * Plugin URL
	 *
	 * The URL to the root directory of the plugin.
	 *
	 * @var string
	 */
	public $plugin_url;


	/**
	 * Plugin File
	 *
	 * The path to the main plugin file.
	 *
	 * @var string
	 */
	public $plugin;




	/**
	 * Constructor
	 *
	 * Initializes the base controller properties.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		// Plugin.
		$inc_dir           = dirname( dirname( __FILE__ ) );
		$plugin_dir        = dirname( $inc_dir );
		$this->plugin_path = plugin_dir_path( $inc_dir );
		$this->plugin_url  = plugin_dir_url( $inc_dir );
		$this->plugin      = plugin_basename( $plugin_dir ) . '/strongetic-page-visits-counter-lite.php';
	}




	/**
	 * Get All Data
	 *
	 * Retrieves an array containing plugin-related data.
	 *
	 * @return array An array of plugin data.
	 * @since 1.0.0
	 */
	public function get_all_data() {
		$data = array(
			'plugin_path' => $this->plugin_path,
			'plugin_url'  => $this->plugin_url,
			'plugin'      => $this->plugin,
		);
		return $data;
	}
}
