<?php
/**
 * Compatibility Action.
 * 
 * @package ULTP\Notice
 * @since v.1.1.0
 */

namespace ULTP;

defined('ABSPATH') || exit;

/**
 * Compatibility class.
 */
class Compatibility{

    /**
	 * Setup class.
	 *
	 * @since v.1.1.0
	 */
    public function __construct(){
        add_action( 'upgrader_process_complete', array($this, 'plugin_upgrade_completed'), 10, 2 );
    }


    /**
	 * Compatibility Class Run after Plugin Upgrade
	 *
	 * @since v.1.1.0
	 */
    public function plugin_upgrade_completed( $upgrader_object, $options ) {
        if( $options['action'] == 'update' && $options['type'] == 'plugin' && isset( $options['plugins'] ) ){
            foreach( $options['plugins'] as $plugin ) {
                if( $plugin == ULTP_BASE ) {
                    $set_settings = array();

                    // Pro Addons Data Init
                    $addon_data = ultimate_post()->get_setting();
                    if (!isset($addon_data['ultp_category'])) {
                        $set_settings['ultp_category'] = 'false';
                    }
                    // if (!isset($addon_data['ultp_builder'])) {
                    //     $set_settings['ultp_builder'] = 'false';
                    // }
                    if (!isset($addon_data['ultp_templates'])) {
                        $set_settings['ultp_templates'] = 'true';
                    }
                    if (!isset($addon_data['ultp_elementor'])) {
                        $set_settings['ultp_elementor'] = 'true';
                    }

                    if (!empty($set_settings)) {
                        foreach ($set_settings as $key => $value) {
                            ultimate_post()->set_setting($key, $value);
                        }
                    }
                }
            }
        }
    }
}