<?php 

if( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DoContact_Frontend {

    //Register hooks
    public static function init(){
        add_shortcode( 'docontact_form', array( __CLASS__, 'render_form' ) );
         
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
        
        //AJAX handler
        // for logged in users
        add_action( 'wp_ajax_docontact_submit', array( __CLASS__, 'handle_form_submission' ) );
        // for non-logged in users
        add_action( 'wp_ajax_nopriv_docontact_submit', array( __CLASS__, 'handle_form_submission' ) );
    }


    public static function get_services(){
        $default_services = array( 'Service 1', 'Service 2', 'Service 3' );
        
        // Allow themes to modify the services list
        $services = apply_filters( 'docontact_services_list', $default_services );
        return $services;
    }

    //shortcode display 
    public static function render_form() { //generate form HTML for the shortcode
        ob_start();

        //get services
        $services = self::get_services();
        ?>
        <div class="docontact-form-wrapper">
        <form id="docontact-form" method="post" action="">
            <div class="docontact-form-group">
                <label for="fullname" class="required">Full Name:</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>

            <div class="docontact-form-group">
                <label for="email" class="required">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="docontact-form-group">
                <label for="phone" class="required">Phone:</label>
    <input type="text" id="phone" name="phone" pattern="[0-9]{10}" maxlength="10" title="Please enter exactly 10 digits" required>

            </div>

            <div class="docontact-form-group">
                <label for="service">Service:</label>
                <select id="service" name="service">
                    <option value="">--Select Service--</option>
                    
                    <?php foreach($services as $service): ?>
                        <option value="<?php echo esc_attr($service); ?>"><?php echo esc_html($service); ?></option>
                    <?php endforeach; ?>
                    
                </select>
            </div>

            <div class="docontact-form-group"> 
                <label for="message">Message</label> 
                <textarea id="message" name="message"></textarea>
            </div>

            <button type="submit">Submit</button>

            <div class="docontact-response"></div>
        </form>
    </div>
        <?php
        return ob_get_clean();
    }

    //Handle form submission
    public static function handle_form_submission() {

        global $wpdb;
        $table = $wpdb->prefix . 'docontact';

        //validate form fields(Sanitize = cleaning input to prevent security issues)
        $name = sanitize_text_field( $_POST['fullname'] );
        $email = sanitize_email( $_POST['email'] ); 
        $phone = sanitize_text_field( $_POST['phone'] );
        $service = sanitize_text_field( $_POST['service'] );
        $message = sanitize_textarea_field( $_POST['message'] );

        if(empty($name) || empty($email) || empty($phone) || empty($service)) {
            wp_send_json( array(
                'success' => 'false',
                'message' => 'Required fields are missing.'
            ));
        }

        //Insert data into database
        $inserted = $wpdb->insert(
            $table,
            array(

                'fullname' => $name,
                'email' => $email,
                'phone' => $phone,
                'service' => $service,
                'message' => $message,
                'submitted_at' => current_time( 'mysql' )
            )
        );

        if($inserted) {
            wp_send_json( array(
                'success' => 'true',
                'message' => 'Form submitted successfully.'
            ));
        } else {
            wp_send_json( array(
                'success' => 'false',
                'message' => 'Failed to submit the form. Please try again.'
            ));
        }
        
        wp_die();
        
    }

    //Enqueue CSS and JS
    public static function enqueue_assets() {
    // CSS
    wp_enqueue_style(
        'docontact-style',
        plugin_dir_url(__FILE__) . '../assets/css/docontact.css'
    );

    // JS
    wp_enqueue_script(
        'docontact-script',
        plugin_dir_url(__FILE__) . '../assets/js/docontact.js',
        array('jquery'),
        null,
        true
    );

    // Pass AJAX URL to JS
    wp_localize_script(
        'docontact-script',
        'docontact_ajax',
        array('ajax_url' => admin_url('admin-ajax.php'))
    );
}


}