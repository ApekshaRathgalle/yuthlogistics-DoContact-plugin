<?php


if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DoContact_Admin {

    public static function add_menu() {
        add_menu_page(
            'DoContact', // Page title
            'DoContact', // Menu title
            'manage_options', // Capability(Only users with this capability can access this menu)
            'docontact', // Unique identifier for the page
            array( 'DoContact_Admin', 'page_html' ), // Callback function
            'dashicons-media-interactive' // Icon 
        );
    }

    public static function page_html(){

        if ( ! current_user_can('manage_options') ) {
            return;
        }
        
        //require_once = includes the specified file only once stop duplicate running ,if this file not included plugin won't run
        require_once plugin_dir_path(__FILE__) . 'class-docontact-list-table.php';
        
        //the object that stores the new object of list table
        $list_table = new DoContact_List_Table();

        //-----------------------Delete action----------------------------------------------------
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {

            //check for nonce security
            if (isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'delete_submission')) {
                
                //global is used to define a variable that can be accessed globally
                global $wpdb;

                //$wpdb->prefix  = wp
                $table = $wpdb->prefix . 'docontact';
                $wpdb->delete($table, ['id' => intval($_GET['id'])], ['%d']); //convert value to integer
                echo "<div class='updated'><p>Submission deleted.</p></div>";
            }
        } 

        //-----------------------------------------Bulk delete action----------------------------------------
        if (isset($_POST['submission_ids']) && is_array($_POST['submission_ids'])) {

            //check_admin_referer - Verifies that the request came from an authenticated admin user.
            check_admin_referer('bulk-' . $list_table->_args['plural']);
            
            global $wpdb;
            $table = $wpdb->prefix . 'docontact';
            //foreach loop to delete multiple selected entries
            foreach ($_POST['submission_ids'] as $id) {
                $wpdb->delete($table, ['id' => intval($id)], ['%d']);
            }
            echo "<div class='updated'><p>Selected submissions deleted.</p></div>";
        }

        echo "<div class='wrap'><h1>Contact Submissions</h1>";
        echo '<form method="post">';
        $list_table->prepare_items();
        $list_table->display();
        echo '</form>';

        echo "</div>";
    }

    
}