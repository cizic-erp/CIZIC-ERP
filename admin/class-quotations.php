<?php

if (!defined('ABSPATH')) {
    exit;
}

class CIZIC_Quotations {

    public function __construct() {

        add_action(
            'admin_post_cizic_save_quotation',
            array($this, 'save_quotation')
        );

    }

    public function quotations_page() {

        require_once CIZIC_PLUGIN_PATH . 'templates/quotations-list.php';

    }

    public function quotation_form_page() {

        require_once CIZIC_PLUGIN_PATH . 'templates/quotation-form.php';

    }

    public function save_quotation() {

        if (!current_user_can('manage_options')) {
            wp_die('Access Denied');
        }

        global $wpdb;

        $table = $wpdb->prefix . 'cizic_quotations';

        $data = array(
            'quotation_no'       => sanitize_text_field($_POST['quotation_no']),
            'quotation_type'     => sanitize_text_field($_POST['quotation_type']),
            'customer_id'        => intval($_POST['customer_id']),
            'subject'            => sanitize_text_field($_POST['subject']),
            'building_name'      => sanitize_text_field($_POST['building_name']),
            'attention'          => sanitize_text_field($_POST['attention']),
            'payment_terms'      => wp_kses_post($_POST['payment_terms']),
            'installation_terms' => wp_kses_post($_POST['installation_terms']),
            'warranty_period'    => sanitize_text_field($_POST['warranty_period']),
            'scope_of_work'      => wp_kses_post($_POST['scope_of_work']),
            'status'             => 'Draft',
            
            'subtotal'    => floatval($_POST['subtotal']),
'vat_type'    => sanitize_text_field($_POST['vat_type']),
'vat_amount'  => floatval($_POST['vat_amount']),
'grand_total' => floatval($_POST['grand_total'])
        );

        $wpdb->insert($table, $data);
        $quotation_id = $wpdb->insert_id;

        $item_table = $wpdb->prefix . 'cizic_quotation_items';

if (!empty($_POST['description'])) {

    foreach ($_POST['description'] as $key => $description) {

        if (trim($description) == '') {
            continue;
        }

        $wpdb->insert($item_table, array(

            'quotation_id' => $quotation_id,
            'sl_no'        => $key + 1,
            'description'  => sanitize_text_field($description),
            'qty'          => floatval($_POST['qty'][$key]),
            'unit'         => sanitize_text_field($_POST['unit'][$key]),
            'unit_price'   => floatval($_POST['unit_price'][$key]),
            'total_price'  => floatval($_POST['total_price'][$key])

        ));

    }

}

        wp_redirect(admin_url('admin.php?page=cizic-quotations'));
        exit;
    }

}