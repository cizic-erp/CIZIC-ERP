<?php

if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;

$table = $wpdb->prefix . 'cizic_quotations';

$quotations = $wpdb->get_results("
    SELECT * FROM $table
    ORDER BY id DESC
");

?>

<div class="wrap">

<h1 class="wp-heading-inline">Quotations</h1>

<a href="<?php echo admin_url('admin.php?page=cizic-add-quotation'); ?>" class="page-title-action">
    Add New Quotation
</a>

<hr class="wp-header-end">

<table class="widefat striped">

<thead>
<tr>
    <th>Quote No</th>
    <th>Type</th>
    <th>Customer</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php

if($quotations){

foreach($quotations as $quotation){

?>

<tr>

<td><?php echo esc_html($quotation->quotation_no); ?></td>

<td><?php echo esc_html($quotation->quotation_type); ?></td>

<?php

$customer_table = $wpdb->prefix . 'cizic_customers';

$customer = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT customer_name FROM $customer_table WHERE id=%d",
        $quotation->customer_id
    )
);

?>

<td>

<?php

echo $customer
    ? esc_html($customer->customer_name)
    : '-';

?>

</td>

<td><?php echo date('d-m-Y', strtotime($quotation->created_at)); ?></td>

<td><?php echo esc_html($quotation->status); ?></td>

<td>

<a class="button button-small"
href="<?php echo admin_url('admin.php?page=cizic-view-quotation&id=' . $quotation->id); ?>">
    View
</a>

<a class="button button-small"
href="?page=cizic-add-quotation&action=edit&id=<?php echo $quotation->id; ?>">
Edit
</a>

<a class="button button-small"
href="?page=cizic-pdf&id=<?php echo $quotation->id; ?>">
PDF
</a>

<a class="button button-small"
style="min-width:70px;text-align:center;"
href="<?php echo admin_url('admin.php?page=cizic-duplicate-quotation&id=' . $quotation->id); ?>">
Duplicate
</a>

<a class="button button-small button-link-delete"
href="<?php echo wp_nonce_url(
    admin_url('admin.php?page=cizic-quotations&action=delete&id=' . $quotation->id),
    'delete_quotation_' . $quotation->id
); ?>"
onclick="return confirm('Are you sure you want to delete this quotation?');">
Delete
</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6" style="text-align:center;">
No quotations found.
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>