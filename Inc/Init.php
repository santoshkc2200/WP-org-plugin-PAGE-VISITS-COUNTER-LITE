<?php
/**
 * INIT
 *
 * DESC:
 * ********************************************************
 * ** AUTOMATIZE call of REGISTER METHODS in all classes **
 * ********************************************************
 *
 * @package Strongetic - count page visits
 */

namespace StrCPVisits_Inc;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


// Final class -> it will never get extended -> used by another class.
final class Init {



	/**
	 * GET SERVICES
	 *
	 * DESC: Store all the classes inside an array.
	 * INFO: To be able to use register_services method, we need to get all classes from BASE and COUNTER folders
	 *       and save/return them as an array.
	 *
	 * @return array Full list of classes
	 * @since 1.0.0
	 */
	public static function get_services() {
		return array(
			'StrCPVisits_Inc\\Base\\Enqueue', // Declare a class that you wish to initialize.
			'StrCPVisits_Inc\\Base\\Settings_Links',
			'StrCPVisits_Inc\\Counter\\frontend\\Total_Visits',
			'StrCPVisits_Inc\\Counter\\backend\\Dashboard_Widget',
			'StrCPVisits_Inc\\API\\Settings_Api',
			'StrCPVisits_Inc\\Ajax\\Counter\\Total_Visits',
			'StrCPVisits_Inc\\Ajax\\SettingsPage\\Save_Settings',
			'StrCPVisits_Inc\\Ajax\\Dashboard_Widget\\Update_Total_Visits_Nr',
			'StrCPVisits_Inc\\Ajax\\Dashboard_Widget\\Update_Page_Data',
			'StrCPVisits_Inc\\Ajax\\Dashboard_Widget\\Delete_Pages',
			'StrCPVisits_Inc\\Ajax\\Dashboard_Widget\\Delete_Page',
			'StrCPVisits_Inc\\Ajax\\Dashboard_Widget\\reset\\Reset_All',
			'StrCPVisits_Inc\\Ajax\\Dashboard_Widget\\reset\\Reset_Page_Type',
			'StrCPVisits_Inc\\Ajax\\Dashboard_Widget\\Toggle_Hidden_Reports',
		);
	}




	/**
	 * REGISTER SERVICES
	 *
	 * DESC: Loop trough the classes, initialize them, and call the register() method if it exist.
	 *
	 * @since 1.0.0
	 */
	public static function register_services() {
		foreach ( self::get_services() as $class ) {
			$service = self::instantiate( $class );
			if ( method_exists( $service, 'register' ) ) {
				$service->register();
			}
		}
	}




	/**
	 * INSTANTIATE
	 *
	 * DESC: Initialize the class.
	 *
	 * @param   class $class    class from the services array
	 * @return  class instance  new instance of the class
	 * @since 1.0.0
	 */
	private static function instantiate( $class ) {
		return new $class();
	}

}
