<?php
/**
 * Plugin Name: DoContact
 * Description: Collect and store visitor contact submissions.
 * Version: 1.0
 * Author: Apeksha
 */

//to prevent direct access(Stops someone from running this PHP file via URL)
if ( ! defined( 'ABSPATH' ) ) {//ABSPATH = in config file of wordpress , it defines the absolute path to the WordPress directory
    exit;
}

class DoContact {
    
    // Constructor to initialize the plugin
    public function __construct() {

        // Load Admin class
        require_once plugin_dir_path(__FILE__) . 'includes/class-docontact-admin.php';

        //Load DB class
        require_once plugin_dir_path(__FILE__) . 'includes/class-docontact-db.php';

        //Load Frontend class
        require_once plugin_dir_path(__FILE__) . 'includes/class-docontact-frontend.php';

        // Create database table on plugin activation
        register_activation_hook(__FILE__, array('DoContact_DB', 'create_table'));

        // Add admin menu
        add_action('admin_menu', array('DoContact_Admin', 'add_menu'));

        // Initialize frontend shortcode
        DoContact_Frontend::init();
    }
}

new DoContact();
