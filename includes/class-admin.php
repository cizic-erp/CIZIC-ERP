<?php

if (!defined('ABSPATH')) {
    exit;
}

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
        ?>
        <div class="wrap">
            <h1>Customers</h1>

            <a href="#" class="page-title-action">Add New Customer</a>

            <table class="widefat striped" style="margin-top:20px;">
                <thead>
                    <tr>
                        <th>Customer Code</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>City</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            No customers found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <?php
    }
}