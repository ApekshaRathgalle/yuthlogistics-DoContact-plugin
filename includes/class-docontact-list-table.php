<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

if(!class_exists('WP_List_Table')){
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class DoContact_List_Table extends WP_List_Table {
       
    private $table_name;
    
    //Constructor for the class
    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'docontact';

        parent::__construct( array(
            'singular' => 'Contact Submission',
            'plural'   => 'Contact Submissions',
            'ajax'     => false
        ) );
    }
    
    public function get_columns() {
    return [
        'cb'           => '<input type="checkbox" />',
        'id'           => 'ID',
        'fullname'     => 'Name',
        'email'        => 'Email',
        'phone'        => 'Phone',
        'service'      => 'Service',
        'message'      => 'Message',
        'submitted_at' => 'Date'
    ];
}

//Remove bottom pagination
protected function display_tablenav( $which ) {
    if ( 'top' === $which ) {
        parent::display_tablenav( $which );
    }
}
    //Checkbox column
    public function column_cb($item) {
        return sprintf('<input type="checkbox" name="submission_ids[]" value="%s" />', $item['id']);
    }
    
    //ID column with delete link
    public function column_id($item) {
        $delete_url = wp_nonce_url(
            admin_url('admin.php?page=docontact&action=delete&id=' . $item['id']),
            'delete_submission'
        );

        return sprintf(
            '%s <a href="%s" style="color:red;">Delete</a>',
            $item['id'],
            $delete_url
        );
    }
    
    //Default column renderer
    public function column_default($item, $column_name) {
        return isset($item[$column_name]) ? esc_html($item[$column_name]) : '';
    }

    //Bulk actions
    public function get_bulk_actions() {
        return [
            'bulk_delete' => 'Delete'
        ];
    }
    
    //Prepare items for display
    public function prepare_items() {
        global $wpdb;
        
        //fetch columns
        $columns = $this->get_columns();
        //no hidden columns
        $hidden = [];
        //no sortable columns
        $sortable = [];
        //store column headers for wp_list_table
        $this->_column_headers = [$columns, $hidden, $sortable];
        
        //-----Pagination settings---
        $per_page = 10;
        $current_page = $this->get_pagenum();//current page number
        $offset = ($current_page - 1) * $per_page;

        $total_items = $wpdb->get_var("SELECT COUNT(*) FROM $this->table_name");

        $this->items = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $this->table_name ORDER BY id DESC LIMIT %d OFFSET %d", 
                $per_page, 
                //to prevent SQL injection
                $offset),
            //return as associative array (keys are column names)
            ARRAY_A
        );

        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page'    => $per_page,
            'total_pages' => ceil($total_items / $per_page)
        ]);
    }
}