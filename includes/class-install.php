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
$quotation_table = $wpdb->prefix . 'cizic_quotations';

$sql2 = "CREATE TABLE $quotation_table (
    id BIGINT(20) NOT NULL AUTO_INCREMENT,
    quotation_no VARCHAR(20) NOT NULL,
    quotation_type VARCHAR(50) NOT NULL,
    customer_id BIGINT(20) NOT NULL,
    subject VARCHAR(255),
    building_name VARCHAR(255),
    attention VARCHAR(255),
    payment_terms TEXT,
    installation_terms TEXT,
    warranty_period VARCHAR(100),
    scope_of_work LONGTEXT,
    status VARCHAR(30) DEFAULT 'Draft',
    subtotal DECIMAL(12,2) DEFAULT 0,
vat_type VARCHAR(20),
vat_amount DECIMAL(12,2) DEFAULT 0,
grand_total DECIMAL(12,2) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) $charset_collate;";
$item_table = $wpdb->prefix . 'cizic_quotation_items';

$sql3 = "CREATE TABLE $item_table (
    id BIGINT(20) NOT NULL AUTO_INCREMENT,
    quotation_id BIGINT(20) NOT NULL,
    sl_no INT NOT NULL,
    description TEXT,
    qty DECIMAL(10,2) DEFAULT 0,
    unit VARCHAR(50),
    unit_price DECIMAL(12,2) DEFAULT 0,
    total_price DECIMAL(12,2) DEFAULT 0,
    PRIMARY KEY (id)
) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        dbDelta($sql2);
        dbDelta($sql3);
    }
}