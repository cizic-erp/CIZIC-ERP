<?php

if (!defined('ABSPATH')) {
    exit;
}
require_once CIZIC_PLUGIN_PATH . 'admin/class-quotations.php';

class CIZIC_Admin {

    public function run() {
        add_action('admin_menu', array($this, 'register_menu'));
    }

    public function register_menu() {

        // Main Menu
        add_menu_page(
            'CIZIC ERP',
            'CIZIC ERP',
            'manage_options',
            'cizic',
            array($this, 'dashboard_page'),
            'dashicons-building',
            25
        );

        // Customers Menu
        add_submenu_page(
            'cizic',
            'Customers',
            'Customers',
            'manage_options',
            'cizic-customers',
            array($this, 'customers_page')
        );

        add_submenu_page(
    'cizic',
    'Quotations',
    'Quotations',
    'manage_options',
    'cizic-quotations',
    array(new CIZIC_Quotations(), 'quotations_page')
);
        add_submenu_page(
    'cizic',
    'Add Customer',
    null,
    'manage_options',
    'cizic-add-customer',
    array($this, 'customer_form_page')
);
add_submenu_page(
    'cizic',
    'Add Quotation',
    null,
    'manage_options',
    'cizic-add-quotation',
    array(new CIZIC_Quotations(), 'quotation_form_page')
);
    }

    public function dashboard_page() {
        ?>
        <div class="wrap">
            <h1>CIZIC ERP Dashboard</h1>
            <p>Welcome to CIZIC ERP Version 1.0.0</p>
        </div>
        <?php
    }

    public function customers_page() {

    require_once CIZIC_PLUGIN_PATH . 'templates/customers-list.php';

}

public function customer_form_page() {

    require_once CIZIC_PLUGIN_PATH . 'templates/customer-form.php';

}

}