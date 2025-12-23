<?php

//ensure this file is being included by a parent file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DoContact_DB{

    public static function create_table(){

        global $wpdb;
        // Define the table name with the WordPress table prefix
        $table_name = $wpdb->prefix . 'docontact';
        // Get the correct character set and collation for the table
        $charset_collate = $wpdb->get_charset_collate();

        // SQL query to create the table
        $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        fullname varchar(255) NOT NULL,
        email varchar(255) NOT NULL,
        phone varchar(20) NOT NULL,
        service varchar(255) NOT NULL,
        message text,
        submitted_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
        ) $charset_collate;";
        
        // Include the upgrade file to use dbDelta function
        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );
    }

}