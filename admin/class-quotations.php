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

        add_action(
        'admin_init',
        array($this,'handle_delete')
    );

    add_action(
        'admin_init',
        array($this,'handle_duplicate')
    );

}

    public function quotations_page() {

        require_once CIZIC_PLUGIN_PATH . 'templates/quotations-list.php';

    }

    public function quotation_form_page() {

        require_once CIZIC_PLUGIN_PATH . 'templates/quotation-form.php';

    }

    public function quotation_view_page() {

    require_once CIZIC_PLUGIN_PATH . 'templates/quotation-view.php';

}

public function quotation_pdf_page() {

    $this->generate_pdf();

}
public function delete_quotation() {

    if (!current_user_can('manage_options')) {
        wp_die('Access Denied');
    }

    if (
        !isset($_GET['id']) ||
        !wp_verify_nonce($_GET['_wpnonce'], 'delete_quotation_' . intval($_GET['id']))
    ) {
        wp_die('Invalid Request');
    }

    global $wpdb;

    $quotation_id = intval($_GET['id']);

    $quotation_table = $wpdb->prefix . 'cizic_quotations';
    $item_table      = $wpdb->prefix . 'cizic_quotation_items';

    // Delete quotation items first
    $wpdb->delete(
        $item_table,
        array(
            'quotation_id' => $quotation_id
        )
    );

    // Delete quotation
    $wpdb->delete(
        $quotation_table,
        array(
            'id' => $quotation_id
        )
    );

    wp_redirect(admin_url('admin.php?page=cizic-quotations&deleted=1'));
    exit;
}
public function handle_delete() {

    if (
        isset($_GET['page']) &&
        $_GET['page'] == 'cizic-quotations' &&
        isset($_GET['action']) &&
        $_GET['action'] == 'delete'
    ) {

        $this->delete_quotation();

    }
}
    public function handle_duplicate() {

    if (
        isset($_GET['page']) &&
        $_GET['page'] == 'cizic-duplicate-quotation' &&
        isset($_GET['id'])
    ) {

        $this->duplicate_quotation();

    }

}
 public function duplicate_quotation() {

    if (!current_user_can('manage_options')) {
        wp_die('Access Denied');
    }

    global $wpdb;

    if (empty($_GET['id'])) {
        wp_die('Quotation not found');
    }

    $old_id = intval($_GET['id']);

    $quotation_table = $wpdb->prefix . 'cizic_quotations';
    $item_table      = $wpdb->prefix . 'cizic_quotation_items';

    // പഴയ quotation
    $quotation = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM $quotation_table WHERE id=%d",
            $old_id
        ),
        ARRAY_A
    );

    if (!$quotation) {
        wp_die('Quotation not found');
    }

    // പുതിയ quotation number
    $last_no = $wpdb->get_var(
        "SELECT quotation_no FROM $quotation_table ORDER BY id DESC LIMIT 1"
    );

    $quotation['quotation_no'] = intval($last_no) + 1;

    // പഴയ ID remove ചെയ്യുക
    unset($quotation['id']);

    // പുതിയ date
    $quotation['created_at'] = current_time('mysql');

    // Draft status
    $quotation['status'] = 'Draft';

    // Insert quotation
    $wpdb->insert($quotation_table, $quotation);

    $new_id = $wpdb->insert_id;

    // പഴയ items
    $items = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM $item_table WHERE quotation_id=%d",
            $old_id
        ),
        ARRAY_A
    );

    foreach ($items as $item) {

        unset($item['id']);

        $item['quotation_id'] = $new_id;

        $wpdb->insert($item_table, $item);
    }

    wp_redirect(
        admin_url(
            'admin.php?page=cizic-add-quotation&action=edit&id=' . $new_id
        )
    );

    exit;
}
    public function save_quotation() {

        if (!current_user_can('manage_options')) {
            wp_die('Access Denied');
        }
 

        global $wpdb;

        $table = $wpdb->prefix . 'cizic_quotations';

  $data = array(

  'quotation_no' => sanitize_text_field($_POST['quotation_no']),
'quotation_type' => sanitize_text_field($_POST['quotation_type']),
    'customer_id'        => intval($_POST['customer_id']),
    'subject'            => sanitize_text_field($_POST['subject']),
    'building_name'      => sanitize_text_field($_POST['building_name']),
    'attention'          => sanitize_text_field($_POST['attention']),
    'payment_terms'      => wp_kses_post($_POST['payment_terms']),
    'installation_terms' => wp_kses_post($_POST['installation_terms']),
    'delivery_terms' => wp_kses_post($_POST['delivery_terms']),
    'warranty_period'    => sanitize_text_field($_POST['warranty_period']),
    'scope_of_work'      => wp_kses_post($_POST['scope_of_work']),
    'status'             => 'Draft',

    'subtotal'           => floatval($_POST['subtotal']),
    'vat_type'           => sanitize_text_field($_POST['vat_type']),
    'vat_amount'         => floatval($_POST['vat_amount']),
    'grand_total'        => floatval($_POST['grand_total']),

    'offer'             => wp_kses_post($_POST['offer']),
    'note'              => wp_kses_post($_POST['note']),
    'customer_scope'    => wp_kses_post($_POST['customer_scope']),
    'warranty'          => wp_kses_post($_POST['warranty']),

);

        if (!empty($_POST['quotation_id'])) {

    $quotation_id = intval($_POST['quotation_id']);

    $wpdb->update(
        $table,
        $data,
        array('id' => $quotation_id)
    );

} else {

    $wpdb->insert($table, $data);

    $quotation_id = $wpdb->insert_id;

}

        $item_table = $wpdb->prefix . 'cizic_quotation_items';
        if (!empty($_POST['quotation_id'])) {

    $wpdb->delete(
        $item_table,
        array(
            'quotation_id' => $quotation_id
        )
    );

}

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

public function generate_pdf() {

    if (!isset($_GET['id'])) {
        wp_die('Quotation ID Missing');
    }

    require_once CIZIC_PLUGIN_PATH . 'vendor/autoload.php';

    global $wpdb;

    $quotation = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}cizic_quotations WHERE id=%d",
            intval($_GET['id'])
        )
    );

    if (!$quotation) {
        wp_die('Quotation Not Found');
    }

    if (ob_get_length()) {
        ob_end_clean();
    }

    define('DOMPDF_RUNNING', true);

    ob_start();

    require CIZIC_PLUGIN_PATH . 'templates/quotation-view.php';

    $html = ob_get_clean();

    $dompdf = new \Dompdf\Dompdf();

    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4', 'portrait');

    $dompdf->render();

    $dompdf->stream(
        'CIZIC-Quotation-' . $quotation->quotation_no . '.pdf',
        array(
            'Attachment' => false
        )
    );

    exit;
}

}