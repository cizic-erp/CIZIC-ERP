<?php

if (!defined('ABSPATH')) {
    exit;
}

class CIZIC_Install {

    public static function install() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'cizic_customers';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id BIGINT(20) NOT NULL AUTO_INCREMENT,
            customer_code VARCHAR(50) NOT NULL,
            customer_name VARCHAR(150) NOT NULL,
            phone VARCHAR(30),
            city VARCHAR(100),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}