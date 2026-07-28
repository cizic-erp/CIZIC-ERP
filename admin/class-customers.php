<?php

if (!defined('ABSPATH')) {
    exit;
}

class CIZIC_Customers {

    public function __construct() {
        add_action('admin_init', array($this, 'save_customer'));
    }

    public function save_customer() {

        if (!isset($_POST['save_customer'])) {
            return;
        }

        if (!wp_verify_nonce($_POST['_wpnonce'], 'cizic_save_customer')) {
            return;
        }

        global $wpdb;

        $table = $wpdb->prefix . 'cizic_customers';

        $result = $wpdb->insert(
            $table,
            array(
                'customer_code' => 'CUS' . time(),
                'customer_name' => sanitize_text_field($_POST['customer_name']),
                'phone'         => sanitize_text_field($_POST['phone']),
                'address'       => sanitize_textarea_field($_POST['address']),
                'email'         => sanitize_email($_POST['email']),
                'city'          => ''
            )
        );

        wp_redirect(admin_url('admin.php?page=cizic-customers'));
        exit;
    }

}